<?php

namespace App\Livewire\Certificates;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Reactive;
use App\Models\Certificate;
use App\Services\CertificateGeneratorService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'all';
    public $perPage = 10;

    #[Reactive]
    public $sortBy = 'created_at';

    #[Reactive]
    public $sortDirection = 'desc';

    public $bulkGenerationResult = null;

    protected $paginationTheme = 'tailwind';
    protected $certificateGeneratorService;

    public function mount()
    {
        $this->status = 'all';
        Log::debug('Index component: Mounting');
        $this->initializeService();
    }

    protected function initializeService()
    {
        try {
            Log::debug('Index component: Attempting to resolve CertificateGeneratorService');
            $this->certificateGeneratorService = app(CertificateGeneratorService::class);
            Log::debug('Index component: CertificateGeneratorService resolved successfully');
        } catch (\Exception $e) {
            Log::error("Index component: Failed to initialize CertificateGeneratorService: {$e->getMessage()}");
            $this->certificateGeneratorService = null;
            $this->dispatch('notify', message: 'Certificate generation service unavailable. Please check dependencies (setasign/fpdi-tcpdf, endroid/qr-code).', type: 'error');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus($value)
    {
        $this->resetPage();
        Log::debug("Status updated to: {$value}");
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function getCertificatesProperty()
    {
        return Certificate::query()
            ->with('company')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('certificate_number', 'like', "%{$this->search}%")
                      ->orWhereHas('company', function ($c) {
                          $c->where('name', 'like', "%{$this->search}%");
                      });
                });
            })
            ->when($this->status !== 'all', function ($query) {
                if ($this->status === 'valid') {
                    $query->valid();
                } elseif ($this->status === 'expired') {
                    $query->expired();
                } elseif ($this->status === 'expiring') {
                    $query->expiringSoon();
                }
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function bulkGenerate()
    {
        Log::debug('Index component: bulkGenerate called');
        
        // Re-initialize service if it's null
        if (is_null($this->certificateGeneratorService)) {
            $this->initializeService();
        }
        
        try {
            if (is_null($this->certificateGeneratorService)) {
                Log::warning('Index component: CertificateGeneratorService is null in bulkGenerate');
                throw new \Exception('Certificate generation service is unavailable. Please check dependencies (setasign/fpdi-tcpdf, endroid/qr-code).');
            }

            $this->bulkGenerationResult = $this->certificateGeneratorService->bulkGenerate();
            $message = "Generated {$this->bulkGenerationResult['generated']} certificates.";
            if (!empty($this->bulkGenerationResult['errors'])) {
                $message .= ' Errors occurred: ' . implode(', ', $this->bulkGenerationResult['errors']);
            }
            $this->dispatch('notify', message: $message, type: empty($this->bulkGenerationResult['errors']) ? 'success' : 'error');
        } catch (\Exception $e) {
            Log::error("Index component: Bulk certificate generation failed: {$e->getMessage()}");
            $this->dispatch('notify', message: 'Bulk generation failed: ' . $e->getMessage(), type: 'error');
        }
    }

    public function regenerate($certificateId)
    {
        try {
            // Re-initialize service if needed
            if (is_null($this->certificateGeneratorService)) {
                $this->initializeService();
            }

            if (is_null($this->certificateGeneratorService)) {
                throw new \Exception('Certificate generation service is unavailable.');
            }

            $certificate = Certificate::with('company')->findOrFail($certificateId);
            $company = $certificate->company;

            // Generate new certificate using the service
            $newCertificate = $this->certificateGeneratorService->generateForCompany($company);

            // Delete old file if it exists
            if ($certificate->file_path && Storage::disk('public')->exists($certificate->file_path)) {
                Storage::disk('public')->delete($certificate->file_path);
            }

            // Mark old certificate as superseded
            $certificate->update(['status' => 'superseded']);

            $this->dispatch('notify', message: 'Certificate regenerated successfully.', type: 'success');
        } catch (\Exception $e) {
            Log::error("Failed to regenerate certificate {$certificateId}: {$e->getMessage()}");
            $this->dispatch('notify', message: 'Failed to regenerate certificate: ' . $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.certificates.index', [
            'certificates' => $this->certificates,
            'bulkGenerationResult' => $this->bulkGenerationResult,
        ]);
    }
}