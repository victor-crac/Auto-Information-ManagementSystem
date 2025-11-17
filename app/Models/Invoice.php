<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path',
        'company_id',
        'status',
        'error_message',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get the company that owns the invoice.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the full file URL for the invoice.
     */
    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    /**
     * Get the filename from the file path.
     */
    public function getFilenameAttribute(): string
    {
        return basename($this->file_path);
    }

    /**
     * Check if the invoice has failed.
     */
    public function hasFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if the invoice was sent successfully.
     */
    public function wasSent(): bool
    {
        return $this->status === 'sent';
    }

    /**
     * Check if the invoice is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Mark the invoice as sent.
     */
    public function markAsSent(): bool
    {
        return $this->update([
            'status' => 'sent',
            'error_message' => null,
        ]);
    }

    /**
     * Mark the invoice as failed with an error message.
     */
    public function markAsFailed(string $errorMessage): bool
    {
        return $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);
    }

    /**
     * Reset the invoice status to pending.
     */
    public function resetToPending(): bool
    {
        return $this->update([
            'status' => 'pending',
            'error_message' => null,
        ]);
    }
}