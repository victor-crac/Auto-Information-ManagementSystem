<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Certificate extends Model
{   

    Use HasFactory; 

    protected $fillable = [
        'company_id',
        'certificate_number',
        'uuid',
        'file_path',
        'issued_on',
        'expires_on',
        'status',
        'version',
        'generated_by',
        'notes',
    ];

    protected $casts = [
        'issued_on' => 'date',
        'expires_on' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // Automatically generate UUID if not set
        static::creating(function ($model) {
            if (!$model->uuid) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopeValid($query)
    {
        return $query->where('status', 'valid')
                     ->whereDate('expires_on', '>=', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
                     ->orWhereDate('expires_on', '<', now());
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('expires_on', [now(), now()->addDays($days)]);
    }
}
