<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitBatch extends Model
{
    protected $fillable = [
        'type', 'total_quantity', 'remaining_quantity', 'notes', 'valid_from', 'valid_until', 'price', 'max_per_member'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(PermitBooking::class);
    }
}

