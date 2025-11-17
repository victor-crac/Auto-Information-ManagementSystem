<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    //
    protected $fillable = [
        'event_id',
        'company_id',
        'participants',
        'status',
    ];


     protected $casts = [
        'participants' => 'array',
    ];
        public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}



