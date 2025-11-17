<?php

namespace App\Jobs;

use App\Mail\InvoiceMail;
use App\Models\Invoice;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $invoice;
    
    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * The maximum number of seconds the job can run.
     */
    public $timeout = 120;

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return [30, 60, 120]; // Wait 30s, then 60s, then 120s between retries
    }

    /**
     * Create a new job instance.
     */
    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Load the invoice with its company relationship
            $invoice = $this->invoice->load('company');
            
            // Verify the invoice still exists and is in pending status
            if (!$invoice->exists || !$invoice->isPending()) {
                Log::warning("Invoice email job skipped - invoice not found or not pending", [
                    'invoice_id' => $this->invoice->id,
                    'status' => $invoice->status ?? 'not_found'
                ]);
                return;
            }

            // Verify company exists and has an email
            if (!$invoice->company) {
                throw new Exception("Company not found for invoice ID: {$invoice->id}");
            }

            if (!$invoice->company->email) {
                throw new Exception("Company email not found for: {$invoice->company->name}");
            }

            // Verify the invoice file still exists
            if (!$this->invoiceFileExists($invoice)) {
                throw new Exception("Invoice file not found at: {$invoice->file_path}");
            }

            Log::info("Sending invoice email", [
                'invoice_id' => $invoice->id,
                'company_id' => $invoice->company->id,
                'company_name' => $invoice->company->name,
                'company_email' => $invoice->company->email,
                'file_path' => $invoice->file_path
            ]);

            // Send the email
            Mail::to($invoice->company->email)
                ->send(new InvoiceMail($invoice));

            // Mark invoice as sent
            $invoice->markAsSent();

            Log::info("Invoice email sent successfully", [
                'invoice_id' => $invoice->id,
                'company_name' => $invoice->company->name,
                'company_email' => $invoice->company->email
            ]);

        } catch (Exception $e) {
            $this->handleFailure($e);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error("Invoice email job failed permanently", [
            'invoice_id' => $this->invoice->id,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Mark the invoice as failed with error message
        $this->invoice->markAsFailed($exception->getMessage());
    }

    /**
     * Handle job failure during execution.
     */
    private function handleFailure(Exception $exception): void
    {
        Log::error("Invoice email sending failed", [
            'invoice_id' => $this->invoice->id,
            'attempt' => $this->attempts(),
            'max_attempts' => $this->tries,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // If this is the final attempt, mark as failed
        if ($this->attempts() >= $this->tries) {
            $this->invoice->markAsFailed($exception->getMessage());
        }

        // Re-throw the exception to trigger retry mechanism
        throw $exception;
    }

    /**
     * Check if the invoice file exists in storage.
     */
    private function invoiceFileExists(Invoice $invoice): bool
    {
        return \Storage::disk('public')->exists($invoice->file_path);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'invoice:' . $this->invoice->id,
            'company:' . $this->invoice->company_id,
            'email-sending'
        ];
    }

    /**
     * Determine the time at which the job should timeout.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(15); // Give up after 15 minutes total
    }

    /**
     * Get the middleware the job should pass through.
     */
    public function middleware(): array
    {
        return [
            // Add rate limiting middleware if needed
            // new \Illuminate\Queue\Middleware\RateLimited('emails'),
        ];
    }
}