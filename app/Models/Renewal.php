<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Renewal extends Model
{
    //
     protected $fillable = [
        'company_id',
        'year',
        'renewed_at',
        'notes',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
