<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Director extends Model
{
    //

    use HasFactory;



     protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'shares',
    ];

    public function company():BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
