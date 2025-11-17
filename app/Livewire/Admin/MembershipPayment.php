<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PaidCompaniesExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MembershipPayment extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all'; // all, paid, unpaid
    public $selectedYear;
    public $perPage = 15;
    public $sortBy = 'name';
    public $sortDirection = 'asc';

    // Additional properties for enhanced functionality
    public $selectedCompanies = [];
    public $bulkAction = '';
    public $showFilters = false;
    public $categoryFilter = 'all';

    protected $paginationTheme = 'bootstrap';
    
    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'selectedYear' => ['except' => ''],
        'sortBy' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
        // 'page' => ['except' => 1],
    ];

    protected $listeners = [
        'companyUpdated' => 'refreshComponent',
        'paymentStatusChanged' => 'handlePaymentStatusChange'
    ];

    public function mount()
    {
        $this->selectedYear = date('Y');
    }

    // Lifecycle hooks for pagination reset
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingSelectedYear()
    {
        $this->resetPage();
        $this->selectedCompanies = []; // Clear selections when year changes
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    // Enhanced sorting with multiple field support
    public function sort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    // Enhanced mark as paid with validation and logging
    public function markAsPaid($companyId)
    {
        try {
            DB::beginTransaction();
            
            $company = Company::findOrFail($companyId);
            
            // Check if already paid for this year
            if ($company->paid_up_year == $this->selectedYear) {
                $this->dispatch('payment-updated', [
                    'message' => "ℹ️ {$company->name} is already marked as paid for {$this->selectedYear}",
                    'type' => 'info'
                ]);
                return;
            }
            
            $company->update([
                'paid_up_year' => $this->selectedYear,
                // 'payment_date' => now(), // Assuming you have this field
                'updated_by' => auth()->id() ?? null
            ]);
            
            // Log the payment action
            Log::info("Payment marked for company", [
                'company_id' => $companyId,
                'company_name' => $company->name,
                'year' => $this->selectedYear,
                'user_id' => auth()->id()
            ]);
            
            DB::commit();
            
            $this->dispatch('payment-updated', [
                'message' => "✅ {$company->name} marked as paid for {$this->selectedYear}",
                'type' => 'success'
            ]);
            
            // Clear cache if you're using caching
            $this->clearStatsCache();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to mark company as paid", [
                'company_id' => $companyId,
                'error' => $e->getMessage()
            ]);
            
            $this->dispatch('payment-updated', [
                'message' => '❌ Error updating payment status: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // Enhanced revoke payment with validation
    public function revokePayment($companyId)
    {
        try {
            DB::beginTransaction();
            
            $company = Company::findOrFail($companyId);
            
            // Check if payment exists to revoke
            if (is_null($company->paid_up_year)) {
                $this->dispatch('payment-updated', [
                    'message' => "ℹ️ {$company->name} has no payment to revoke",
                    'type' => 'info'
                ]);
                return;
            }
            
            $previousYear = $company->paid_up_year;
            $company->update([
                'paid_up_year' => null,
                'payment_date' => null,
                'updated_by' => auth()->id() ?? null
            ]);
            
            // Log the revocation
            Log::info("Payment revoked for company", [
                'company_id' => $companyId,
                'company_name' => $company->name,
                'previous_year' => $previousYear,
                'user_id' => auth()->id()
            ]);
            
            DB::commit();
            
            $this->dispatch('payment-updated', [
                'message' => "🔄 Payment revoked for {$company->name} (was paid for {$previousYear})",
                'type' => 'warning'
            ]);
            
            $this->clearStatsCache();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to revoke payment", [
                'company_id' => $companyId,
                'error' => $e->getMessage()
            ]);
            
            $this->dispatch('payment-updated', [
                'message' => '❌ Error revoking payment: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // Bulk actions for selected companies
    public function executeBulkAction()
    {
        if (empty($this->selectedCompanies) || empty($this->bulkAction)) {
            $this->dispatch('payment-updated', [
                'message' => '⚠️ Please select companies and an action',
                'type' => 'warning'
            ]);
            return;
        }

        try {
            DB::beginTransaction();
            
            $companies = Company::whereIn('id', $this->selectedCompanies)->get();
            $count = 0;
            
            foreach ($companies as $company) {
                if ($this->bulkAction === 'mark_paid') {
                    if ($company->paid_up_year != $this->selectedYear) {
                        $company->update([
                            'paid_up_year' => $this->selectedYear,
                            'payment_date' => now(),
                            'updated_by' => auth()->id() ?? null
                        ]);
                        $count++;
                    }
                } elseif ($this->bulkAction === 'revoke_payment') {
                    if (!is_null($company->paid_up_year)) {
                        $company->update([
                            'paid_up_year' => null,
                            'payment_date' => null,
                            'updated_by' => auth()->id() ?? null
                        ]);
                        $count++;
                    }
                }
            }
            
            DB::commit();
            
            $action = $this->bulkAction === 'mark_paid' ? 'marked as paid' : 'payment revoked';
            $this->dispatch('payment-updated', [
                'message' => "✅ {$count} companies {$action}",
                'type' => 'success'
            ]);
            
            $this->selectedCompanies = [];
            $this->bulkAction = '';
            $this->clearStatsCache();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('payment-updated', [
                'message' => '❌ Bulk action failed: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // Enhanced export with better error handling
    public function exportPaidCompanies()
    {
        try {
            $query = Company::where('paid_up_year', $this->selectedYear);
            
            // Apply search filter to export if active
            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('license_number', 'like', '%' . $this->search . '%')
                      ->orWhere('auto_number', 'like', '%' . $this->search . '%');
                });
            }
            
            $paidCount = $query->count();
            
            if ($paidCount === 0) {
                $this->dispatch('payment-updated', [
                    'message' => '📋 No paid companies found for export with current filters',
                    'type' => 'info'
                ]);
                return;
            }

            $fileName = "paid_companies_{$this->selectedYear}_" . date('Y-m-d_H-i-s') . ".xlsx";
            
            $this->dispatch('payment-updated', [
                'message' => "📊 Exporting {$paidCount} paid companies...",
                'type' => 'info'
            ]);

            return Excel::download(
                new PaidCompaniesExport($this->selectedYear, $this->search), 
                $fileName
            );
            
        } catch (\Exception $e) {
            Log::error("Export failed", [
                'year' => $this->selectedYear,
                'search' => $this->search,
                'error' => $e->getMessage()
            ]);
            
            $this->dispatch('payment-updated', [
                'message' => '❌ Export failed: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }
  
    // Enhanced reset with better confirmation
    public function resetAllPayments()
    {
        try {
            DB::beginTransaction();
            
            $query = Company::where('paid_up_year', '!=', null);
            
            // Optionally limit reset to current year only
            // $query->where('paid_up_year', $this->selectedYear);
            
            $affectedCount = $query->count();
            
            if ($affectedCount === 0) {
                $this->dispatch('payment-updated', [
                    'message' => '📋 No payments to reset',
                    'type' => 'info'
                ]);
                return;
            }

            // Log before reset
            Log::warning("Bulk payment reset initiated", [
                'affected_count' => $affectedCount,
                'user_id' => auth()->id(),
                'timestamp' => now()
            ]);

            $query->update([
                'paid_up_year' => null,
                'payment_date' => null,
                'updated_by' => auth()->id() ?? null
            ]);
            
            DB::commit();
            
            $this->dispatch('payment-updated', [
                'message' => "🔄 Reset {$affectedCount} company payments",
                'type' => 'success'
            ]);
            
            $this->clearStatsCache();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Reset failed", [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            $this->dispatch('payment-updated', [
                'message' => '❌ Reset failed: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // Enhanced companies query with better filtering
    public function getCompaniesProperty()
    {
        $query = Company::query()
            ->select([
                'id', 'auto_number', 'name', 'license_number', 
                'category', 'paid_up_year', 'email', 'contact_phone',
                'created_at', 'updated_at'
            ]);

        // Apply search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('license_number', 'like', '%' . $this->search . '%')
                  ->orWhere('auto_number', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        // Apply category filter
        if ($this->categoryFilter !== 'all') {
            $query->where('category', $this->categoryFilter);
        }

        // Apply status filter
        if ($this->statusFilter === 'paid') {
            $query->where('paid_up_year', $this->selectedYear);
        } elseif ($this->statusFilter === 'unpaid') {
            $query->where(function ($q) {
                $q->whereNull('paid_up_year')
                  ->orWhere('paid_up_year', '!=', $this->selectedYear);
            });
        }

        // Apply sorting
        if ($this->sortBy === 'auto_number') {
            $query->orderByRaw('CAST(auto_number AS UNSIGNED) ' . $this->sortDirection);
        } else {
            $query->orderBy($this->sortBy, $this->sortDirection);
        }

        return $query->paginate($this->perPage);
    }

    // Cached stats for better performance
    public function getStatsProperty()
    {
        $cacheKey = "membership_stats_{$this->selectedYear}_{$this->search}_{$this->categoryFilter}";
        
        return Cache::remember($cacheKey, 300, function () { // Cache for 5 minutes
            $baseQuery = Company::query();

            // Apply search filter to stats if active
            if (!empty($this->search)) {
                $baseQuery->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('license_number', 'like', '%' . $this->search . '%')
                      ->orWhere('auto_number', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            }

            // Apply category filter
            if ($this->categoryFilter !== 'all') {
                $baseQuery->where('category', $this->categoryFilter);
            }

            $total = $baseQuery->count();
            $paid = (clone $baseQuery)->where('paid_up_year', $this->selectedYear)->count();
            $unpaid = $total - $paid;

            return [
                'total' => $total,
                'paid' => $paid,
                'unpaid' => $unpaid,
                'showing' => $this->companies->count(),
                'payment_rate' => $total > 0 ? round(($paid / $total) * 100, 1) : 0
            ];
        });
    }

    // Get unique categories for filtering
    public function getCategoriesProperty()
    {
        return Cache::remember('company_categories', 3600, function () {
            return Company::whereNotNull('category')
                         ->distinct()
                         ->pluck('category')
                         ->sort()
                         ->values();
        });
    }

    // Utility methods
    public function clearStatsCache()
    {
        Cache::forget("membership_stats_{$this->selectedYear}_{$this->search}_{$this->categoryFilter}");
    }

    public function refreshComponent()
    {
        $this->clearStatsCache();
        // Force refresh of computed properties
        unset($this->companies, $this->stats);
    }

    public function handlePaymentStatusChange($data)
    {
        $this->refreshComponent();
        
        $this->dispatch('payment-updated', [
            'message' => $data['message'] ?? 'Payment status updated',
            'type' => $data['type'] ?? 'info'
        ]);
    }

    // Reset filters
    public function resetFilters()
    {
        $this->search = '';
        $this->statusFilter = 'all';
        $this->categoryFilter = 'all';
        $this->selectedCompanies = [];
        $this->resetPage();
        $this->clearStatsCache();
    }

    // Toggle company selection
    public function toggleCompanySelection($companyId)
    {
        if (in_array($companyId, $this->selectedCompanies)) {
            $this->selectedCompanies = array_diff($this->selectedCompanies, [$companyId]);
        } else {
            $this->selectedCompanies[] = $companyId;
        }
    }

    // Select all visible companies
    public function selectAllVisible()
    {
        $this->selectedCompanies = $this->companies->pluck('id')->toArray();
    }

    // Clear all selections
    public function clearSelection()
    {
        $this->selectedCompanies = [];
    }


public function render()
{
    $query = Company::query();

    // Apply filters
    if ($this->search) {
        $query->where('name', 'like', "%{$this->search}%")
              ->orWhere('license_number', 'like', "%{$this->search}%");
    }

    if ($this->statusFilter === 'paid') {
        $query->where('paid_up_year', $this->selectedYear);
    } elseif ($this->statusFilter === 'unpaid') {
        $query->where(function ($q) {
            $q->where('paid_up_year', '!=', $this->selectedYear)
              ->orWhereNull('paid_up_year');
        });
    }

    return view('livewire.admin.membership-payment', [
        'companies' => $query->orderBy('name')->paginate(10),
        'stats' => $this->stats,
        'categories' => $this->categories
    ]);
}

}