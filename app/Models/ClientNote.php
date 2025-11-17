<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientNote extends Model
{
    //
     protected $fillable = [
        'company_id',
        'note',
        'created_by', // ID of user who wrote the note (optional)
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
