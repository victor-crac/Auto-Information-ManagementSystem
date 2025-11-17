<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;

    /**
     * Create a new message instance.
     */
    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice->load('company');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = config('invoices.email.subject', 'Your Invoice from ' . config('app.name'));
        $fromEmail = config('invoices.email.from_email', config('mail.from.address'));
        $fromName = config('invoices.email.from_name', config('app.name'));

        return new Envelope(
            from: new Address($fromEmail, $fromName),
            subject: $subject,
            tags: ['invoice', 'company:' . $this->invoice->company_id],
            metadata: [
                'invoice_id' => $this->invoice->id,
                'company_id' => $this->invoice->company_id,
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.index',
            text: 'emails.invoice-text',
            with: [
                'invoice' => $this->invoice,
                'company' => $this->invoice->company,
                'appName' => config('app.name'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        $attachments = [];

        // Verify the file exists before attaching
        if (Storage::disk('public')->exists($this->invoice->file_path)) {
            $attachments[] = Attachment::fromStorageDisk('public', $this->invoice->file_path)
                ->as($this->getAttachmentFilename())
                ->withMime('application/pdf');
        }

        return $attachments;
    }

    /**
     * Generate a clean filename for the attachment.
     */
    private function getAttachmentFilename(): string
    {
        // Use original filename or generate one based on company name
        $originalName = $this->invoice->filename;
        $companyName = $this->invoice->company->name;
        
        // If filename doesn't contain company name, prepend it
        if (!str_contains(strtolower($originalName), strtolower($companyName))) {
            $cleanCompanyName = preg_replace('/[^A-Za-z0-9\-_]/', '', str_replace(' ', '_', $companyName));
            return $cleanCompanyName . '_Invoice_' . now()->format('Y-m-d') . '.pdf';
        }

        return $originalName;
    }

    /**
     * Build the message (Laravel 9 compatibility method).
     * This method provides backward compatibility if needed.
     */
    public function build()
    {
        $subject = config('invoices.email.subject', 'Your Invoice from ' . config('app.name'));
        
        $mail = $this->subject($subject)
                    ->view('emails.index')
                    ->text('emails.invoice-text')
                    ->with([
                        'invoice' => $this->invoice,
                        'company' => $this->invoice->company,
                        'appName' => config('app.name'),
                    ]);

        // Attach the PDF if it exists
        if (Storage::disk('public')->exists($this->invoice->file_path)) {
            $mail->attachFromStorageDisk(
                'public',
                $this->invoice->file_path,
                $this->getAttachmentFilename(),
                [
                    'mime' => 'application/pdf',
                ]
            );
        }

        return $mail;
    }
}