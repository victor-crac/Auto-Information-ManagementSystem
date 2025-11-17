<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitBooking extends Model
{
    protected $fillable = [
        'permit_batch_id', 'company_id', 'quantity', 'preferred_sector', 'preferred_date', 'notes', 'status'
    ];
  protected $casts = [
    'preferred_date' => 'date',
];
    public function permitBatch(): BelongsTo
    {
        return $this->belongsTo(PermitBatch::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
