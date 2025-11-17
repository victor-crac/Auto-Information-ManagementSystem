<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permit extends Model
{
    //
     protected $fillable = [
        'company_id',
        'sector',          // e.g. "Wildlife", "Transport", etc.
        'track_date',      // When the permit was issued or logged
        'number_of_permits',
        'quarter',         // Q1, Q2, Q3, Q4
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
