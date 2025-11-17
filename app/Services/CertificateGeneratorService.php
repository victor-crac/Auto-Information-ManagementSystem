<?php

namespace App\Services;

use App\Exceptions\CertificateTemplateNotFoundException;
use App\Models\Certificate;
use App\Models\Company;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
// use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use setasign\Fpdi\Tcpdf\Fpdi;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;

class CertificateGeneratorService
{
    protected Filesystem $storage;

    public function __construct(Filesystem $storage)
    {
        $this->storage = $storage;
    }

    public function generateForCompany(Company $company): Certificate
    {
        return DB::transaction(function () use ($company) {
            try {
                $category = $company->category->value;
                $config = Config::get("certificate_templates.{$category}");

                // Validate configuration
                if (!$config || !isset($config['template'], $config['company_name'], $config['qr_code'])) {
                    throw new \InvalidArgumentException("Invalid configuration for category {$category}");
                }

                $templatePath = storage_path("app/public/certificate_templates/{$config['template']}");

                if (!Storage::disk('public')->exists("certificate_templates/{$config['template']}")) {
                    throw new CertificateTemplateNotFoundException("Template for {$category} not found at {$templatePath}");
                }
                
                // Generate unique filename first
                $fileName = 'certificates/' . Str::uuid() . '.pdf';
                
                // Get next version number
                $nextVersion = ($company->latestCertificate?->version ?? 0) + 1;
                
                // Create certificate record with file path
                $certificate = Certificate::create([
                    'company_id' => $company->id,
                    'certificate_number' => $this->generateCertificateNumber(),
                    'version' => $nextVersion,
                    'generated_by' => auth()->check() ? auth()->id() : config('certificate.default_user_id', 1),
                    'issued_on' => now(),
                    'file_path' => $fileName,
                    'expires_on' => now()->addYear(),
                ]);

                // Initialize PDF
                $pdf = new Fpdi();
                $pageCount = $pdf->setSourceFile($templatePath);

                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $templateId = $pdf->importPage($pageNo);
                    $size = $pdf->getTemplateSize($templateId);
                    $orientation = ($size['width'] > $size['height']) ? 'L' : 'P';

                    $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                    $pdf->useTemplate($templateId);
                    $pdf->SetFont('Helvetica', '', 25);

                    // Add company name (centered)
                    if (isset($config['company_name'])) {
                        $textWidth = $pdf->GetStringWidth($company->name);
                        $centerX = ($size['width'] - $textWidth) / 2;
                        $pdf->Text($centerX, $config['company_name']['y'], $company->name);
                    }

                    // Add registration number
                    if (isset($config['registration_number'])) {
                        $pdf->Text(
                            $config['registration_number']['x'],
                            $config['registration_number']['y'],
                            $company->registration_number
                        );
                    }

                    // Generate and add QR code using endroid/qr-code v6
                    $qrFileName = 'tmp_qr_' . Str::uuid() . '.png';
                    $qrPath = 'tmp/' . $qrFileName;

                    $qrBuilder = new Builder(
                        writer: new PngWriter(),
                        data: route('verify.certificate', $certificate->uuid),
                        encoding: new Encoding('UTF-8'),
                        // errorCorrectionLevel: new ErrorCorrectionLevelHigh(),
                        errorCorrectionLevel: ErrorCorrectionLevel::High,
                        size: 300,
                        margin: 10
                    );

                    $result = $qrBuilder->build();

                    // Store QR code temporarily
                    $this->storage->put($qrPath, $result->getString());

                    // Add QR code to PDF
                    $pdf->Image(
                        $this->storage->path($qrPath),
                        $config['qr_code']['x'],
                        $config['qr_code']['y'],
                        $config['qr_code']['width'],
                        $config['qr_code']['height']
                    );

                    // Clean up temporary QR code file
                    $this->storage->delete($qrPath);
                }

                // Save PDF to storage
                $pdfContent = $pdf->Output("",'S');
                $saved = Storage::disk('public')->put($fileName, $pdfContent);
                
                if (!$saved) {
                    throw new \Exception('Failed to save PDF file to storage');
                }

                Log::info("Certificate generated successfully", [
                    'certificate_id' => $certificate->id,
                    'company_id' => $company->id,
                    'version' => $nextVersion,
                    'file_path' => $fileName
                ]);

                return $certificate;

            } catch (\Exception $e) {
                Log::error("Failed to generate certificate for company {$company->id}: {$e->getMessage()}", [
                    'company_id' => $company->id,
                    'exception' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                // If certificate was created but file generation failed, delete the record
                if (isset($certificate)) {
                    $certificate->delete();
                }
                
                throw $e;
            }
        });
    }

    public function bulkGenerate(): array
    {
        $generated = 0;
        $errors = [];

        Company::where('paid_up_year', now()->year)
            ->chunk(100, function ($companies) use (&$generated, &$errors) {
                foreach ($companies as $company) {
                    try {
                        $certificate = $this->generateForCompany($company);
                        $generated++;
                        
                        Log::info("Bulk generation: Certificate created for company {$company->id}", [
                            'certificate_id' => $certificate->id,
                            'version' => $certificate->version
                        ]);
                    } catch (\Exception $e) {
                        $errorMessage = "Failed to generate certificate for company {$company->id}: {$e->getMessage()}";
                        $errors[] = $errorMessage;
                        Log::error($errorMessage, [
                            'company_id' => $company->id,
                            'exception' => $e->getMessage()
                        ]);
                    }
                }
            });

        return [
            'generated' => $generated,
            'errors' => $errors,
        ];
    }

    /**
     * Get the full path for downloading a certificate
     */
    public function getCertificateDownloadPath(Certificate $certificate): ?string
    {
        if (!$certificate->file_path) {
            return null;
        }

        if (!Storage::disk('public')->exists($certificate->file_path)) {
            Log::warning("Certificate file not found", [
                'certificate_id' => $certificate->id,
                'file_path' => $certificate->file_path,
                'version' => $certificate->version
            ]);
            return null;
        }

        return Storage::disk('public')->path($certificate->file_path);
    }

    /**
     * Check if certificate file exists
     */
    public function certificateFileExists(Certificate $certificate): bool
    {
        return $certificate->file_path && Storage::disk('public')->exists($certificate->file_path);
    }

    /**
     * Get certificate file URL for viewing
     */
    public function getCertificateUrl(Certificate $certificate): ?string
    {
        if (!$this->certificateFileExists($certificate)) {
            return null;
        }

        return Storage::disk('public')->url($certificate->file_path);
    }

    /**
     * Generate a new version of an existing certificate
     */
    public function regenerateForCompany(Company $company): Certificate
    {
        Log::info("Regenerating certificate for company {$company->id}");
        
        return $this->generateForCompany($company);
    }

    /**
     * Get the latest certificate for a company
     */
    public function getLatestCertificate(Company $company): ?Certificate
    {
        return $company->certificates()
            ->orderBy('version', 'desc')
            ->first();
    }

    protected function generateCertificateNumber(): string
    {
        return 'AUTO-' . now()->year . '-' . random_int(10000, 99999);
    }
}