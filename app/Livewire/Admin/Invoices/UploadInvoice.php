<?php

namespace App\Livewire\Admin\Invoices;

use App\Jobs\SendInvoiceEmail;
use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UploadInvoice extends Component
{
    use WithFileUploads;

    #[Validate('required|mimes:pdf|max:10240')] // Max 10MB
    public $invoiceFile;

    public $uploading = false;
    
    // Configuration for case-sensitive matching
    public $caseSensitiveMatching = true;

    public function mount()
    {
        // You can change this to false for case-insensitive matching
        $this->caseSensitiveMatching = config('invoices.case_sensitive_matching', true);
    }

    public function uploadInvoice()
    {
        $this->validate();
        
        $this->uploading = true;

        try {
            // Extract company name from filename
            $filename = $this->invoiceFile->getClientOriginalName();
            $companyName = $this->extractCompanyNameFromFilename($filename);
            
            // Find matching company
            $company = $this->findMatchingCompany($companyName);

            ///log

            $filePath = $this->storeInvoiceFile($filename);
        $invoice = Invoice::create([
            'file_path' => $filePath,
            'company_id' => $company->id,
            'status' => 'pending'
        ]);

        Log::debug("Attempting to dispatch SendInvoiceEmail for invoice ID: {$invoice->id}, company ID: {$company->id}");
        SendInvoiceEmail::dispatch($invoice);
        Log::debug("Successfully dispatched SendInvoiceEmail for invoice ID: {$invoice->id}");

        session()->flash('success', 'Invoice uploaded and queued for sending to ' . $company->name);
            
            if (!$company) {
                $this->addError('invoiceFile', "No matching company found for '{$companyName}'");
                Log::warning("Invoice upload failed - no matching company found", [
                    'filename' => $filename,
                    'extracted_name' => $companyName,
                    'case_sensitive' => $this->caseSensitiveMatching
                ]);
                return;
            }

            // Store the PDF file
            $filePath = $this->storeInvoiceFile($filename);
            
            // Create invoice record
            $invoice = Invoice::create([
                'file_path' => $filePath,
                'company_id' => $company->id,
                'status' => 'pending'
            ]);

            // Dispatch email job
            SendInvoiceEmail::dispatch($invoice);

            // Success message
            session()->flash('success', 'Invoice uploaded and queued for sending to ' . $company->name);
            
            Log::info("Invoice uploaded successfully", [
                'invoice_id' => $invoice->id,
                'company_id' => $company->id,
                'company_name' => $company->name,
                'filename' => $filename
            ]);

            // Reset form
            $this->reset(['invoiceFile']);
            
            // Refresh the invoices list
            $this->dispatch('invoice-uploaded');

        } catch (\Exception $e) {
            $this->addError('invoiceFile', 'An error occurred while uploading the invoice.');
            Log::error("Invoice upload error", [
                'filename' => $filename ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        } finally {
            $this->uploading = false;
        }
    }

    /**
     * Extract company name from PDF filename
     * Removes .pdf extension and cleans the name
     */
    private function extractCompanyNameFromFilename(string $filename): string
    {
        // Remove .pdf extension
        $name = pathinfo($filename, PATHINFO_FILENAME);
        
        // Optional: Clean up common separators/formats
        // You can customize this based on your filename patterns
        $name = str_replace(['_', '-'], ' ', $name);
        $name = trim($name);
        
        return $name;
    }

    /**
     * Find matching company based on extracted name
     */
    private function findMatchingCompany(string $companyName): ?Company
    {
        if ($this->caseSensitiveMatching) {
            return Company::where('name', $companyName)->first();
        } else {
            return Company::whereRaw('LOWER(name) = LOWER(?)', [$companyName])->first();
        }
    }

    /**
     * Store the invoice file in the public disk
     */
    private function storeInvoiceFile(string $originalFilename): string
    {
        // Generate unique filename to prevent conflicts
        $timestamp = now()->format('Y-m-d_H-i-s');
        $uniqueFilename = $timestamp . '_' . $originalFilename;
        
        // Store in public/invoices directory
        return $this->invoiceFile->storeAs('invoices', $uniqueFilename, 'public');
    }

    /**
     * Get all invoices for display in table
     */
    public function getInvoicesProperty()
    {
        return Invoice::with('company')
            ->latest()
            ->take(20) // Limit to recent 20 invoices
            ->get();
    }

    /**
     * Refresh the invoices list
     */
    public function refreshInvoices()
    {
        // This will trigger a re-render of the component
        $this->dispatch('$refresh');
    }

    /**
     * Toggle case sensitivity setting (for testing/admin purposes)
     */
    public function toggleCaseSensitivity()
    {
        $this->caseSensitiveMatching = !$this->caseSensitiveMatching;
        session()->flash('info', 'Case sensitivity toggled to: ' . ($this->caseSensitiveMatching ? 'ON' : 'OFF'));
    }

    /**
     * Retry failed invoice (future enhancement)
     */
    public function retryInvoice($invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        
        if ($invoice && $invoice->hasFailed()) {
            $invoice->resetToPending();
            SendInvoiceEmail::dispatch($invoice);
            session()->flash('success', 'Invoice queued for retry');
        }
    }

    public function render()
    {
        return view('livewire.admin.invoices.upload-invoice', [
            'invoices' => $this->invoices
        ]);
    }
}