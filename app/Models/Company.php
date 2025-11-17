<?php

namespace App\Models;

use App\CompanyCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'auto_number',
        'name',
        'license_number',
        'registration_number',
        'email',
        'website',
        'contact_phone',
        'physical_address',
        'category',
        'membership_start_date',
        'tourism_start_date',
        'paid_up_year',
        'additional_notes',
        'profile_completed',
    ];

    protected $casts = [
        'membership_start_date' => 'date',
        'tourism_start_date' => 'date',
        'paid_up_year' => 'integer',
        'profile_completed' => 'boolean',
        'category' => CompanyCategory::class,
    ];


    /*..............................................................................
Eloquent  Scope

    /*..................................................................................*/


        public function scopeEligibleForCertificate($query)
    {
        return $query->where('profile_completed', true)
            ->whereNotNull('registration_number')
            ->where('paid_up_year', now()->year);
    }

    public function scopeWithoutCurrentCertificate($query)
    {
        return $query->whereDoesntHave('certificates', function ($q) {
            $q->whereYear('issued_on', now()->year);
        });
    }

     public function scopePaidForYear($query, $year = null)
    {
        $year = $year ?? date('Y');
        return $query->where('paid_up_year', $year);
    }

    public function scopeUnpaidForYear($query, $year = null)
    {
        $year = $year ?? date('Y');
        return $query->where(function ($q) use ($year) {
            $q->whereNull('paid_up_year')
              ->orWhere('paid_up_year', '!=', $year);
        });
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSearchByName($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    public function scopeSearchByLicense($query, $search)
    {
        return $query->where('license_number', 'like', "%{$search}%");
    }

    // Accessor for payment status
    public function getPaymentStatusAttribute()
    {
        $currentYear = date('Y');
        return $this->paid_up_year == $currentYear ? 'paid' : 'unpaid';
    }

    public function getPaymentStatusForYearAttribute()
    {
        return function ($year = null) {
            $year = $year ?? date('Y');
            return $this->paid_up_year == $year ? 'paid' : 'unpaid';
        };
    }

    // Helper method to check if paid for specific year
    public function isPaidForYear($year = null)
    {
        $year = $year ?? date('Y');
        return $this->paid_up_year == $year;
    }

    // Get formatted membership duration
    public function getMembershipDurationAttribute()
    {
        if (!$this->membership_start_date) {
            return 'Unknown';
        }

        $start = Carbon::parse($this->membership_start_date);
        $now = Carbon::now();
        
        $years = $start->diffInYears($now);
        $months = $start->copy()->addYears($years)->diffInMonths($now);
        
        if ($years > 0) {
            return $years . ' year' . ($years > 1 ? 's' : '') . 
                   ($months > 0 ? ', ' . $months . ' month' . ($months > 1 ? 's' : '') : '');
        }
        
        return $months . ' month' . ($months > 1 ? 's' : '');
    }

    // Get payment history (if you want to track historical payments)
    public function getPaymentHistoryAttribute()
    {
        // This would require a separate payments table for full history
        // For now, just return current status
        return [
            'current_year' => date('Y'),
            'status' => $this->getPaymentStatusAttribute(),
            'paid_up_year' => $this->paid_up_year
        ];
    }

    // Static method to get payment statistics
    public static function getPaymentStats($year = null)
    {
        $year = $year ?? date('Y');
        
        $total = static::count();
        $paid = static::paidForYear($year)->count();
        $unpaid = $total - $paid;
        
        return [
            'total' => $total,
            'paid' => $paid,
            'unpaid' => $unpaid,
            'percentage_paid' => $total > 0 ? round(($paid / $total) * 100, 2) : 0
        ];
    }

    // Method to mark as paid for current year
    public function markAsPaid($year = null)
    {
        $year = $year ?? date('Y');
        return $this->update(['paid_up_year' => $year]);
    }

    // Method to revoke payment
    public function revokePayment()
    {
        return $this->update(['paid_up_year' => null]);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function directors(): HasMany
    {
        return $this->hasMany(Director::class, 'company_id');
    }

    public function permits(): HasMany
    {
        return $this->hasMany(Permit::class, 'company_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'company_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(Renewal::class, 'company_id');
    }



    public function eventRegistrations(): HasMany
    {
    return $this->hasMany(EventRegistration::class, 'company_id');
    }
    public function clientNotes(): HasMany
    {
        return $this->hasMany(ClientNote::class, 'company_id');
    }



    public function latestRenewal(): HasOne
    {
        return $this->hasOne(Renewal::class, 'company_id')->latestOfMany();
    }

    public function latestCertificate(): HasOne
    {
        return $this->hasOne(Certificate::class, 'company_id')->latestOfMany();
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'company_id');
    }


/**
 * Get the invoices for the company.
 */
public function invoices(): HasMany
{
    return $this->hasMany(Invoice::class);
}

/**
 * Get the latest invoice for the company.
 */
public function latestInvoice()
{
    return $this->hasOne(Invoice::class)->latest();
}

/**
 * Get pending invoices for the company.
 */
public function pendingInvoices(): HasMany
{
    return $this->hasMany(Invoice::class)->where('status', 'pending');
}

/**
 * Get sent invoices for the company.
 */
public function sentInvoices(): HasMany
{
    return $this->hasMany(Invoice::class)->where('status', 'sent');
}

/**
 * Get failed invoices for the company.
 */
public function failedInvoices(): HasMany
{
    return $this->hasMany(Invoice::class)->where('status', 'failed');
}

}
