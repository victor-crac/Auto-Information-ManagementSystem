<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    //
    protected $fillable = [
        'title', 'file_path', 'category', 'visibility', 'company_ids',
    ];

    protected $casts = [
        'company_ids' => 'array',
    ];

}
