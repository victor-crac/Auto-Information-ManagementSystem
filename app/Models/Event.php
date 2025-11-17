<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    //

     protected $fillable = [
        'title',
        'type',
        'description',
        'slots',
        'start_datetime',
        'end_datetime',
        'venue',
        'location_map_url',
    ];


    public function registrations(): HasMany
{
    return $this->hasMany(EventRegistration::class, 'event_id');
}
}
