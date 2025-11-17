<div class="max-w-7xl mx-auto p-6 space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Membership Payment Tracker - {{ $selectedYear }}</h1>

        <div class="flex gap-3 mt-4 md:mt-0">
            <button wire:click="exportPaidCompanies"
                    wire:loading.attr="disabled"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow-sm flex items-center gap-2 disabled:opacity-50">
                <svg wire:loading.remove wire:target="exportPaidCompanies" class="h-5 w-5" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                     d="M12 10v6m0 0l-3-3m3 3l3-3M5 5h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <svg wire:loading wire:target="exportPaidCompanies" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.4 0 0 5.4 0 12h4z"/>
                </svg>
                <span wire:loading.remove>Export Paid</span>
                <span wire:loading>Exporting...</span>
            </button>

            <button wire:click="resetAllPayments"
                    onclick="confirm('Are you sure you want to reset all paid statuses?') || event.stopImmediatePropagation()"
                    wire:loading.attr="disabled"
                    class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg shadow-sm flex items-center gap-2 disabled:opacity-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2H15"/>
                </svg>
                Reset All
            </button>
        </div>
    </div>

    {{-- Stats Section --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <x-stat-box title="Total Companies" :value="$stats['total']" color="blue" />
        <x-stat-box title="Paid {{ $selectedYear }}" :value="$stats['paid']" color="green" />
        <x-stat-box title="Unpaid" :value="$stats['unpaid']" color="red" />
        <x-stat-box title="Payment Rate"
                    :value="$stats['total'] > 0 ? round(($stats['paid'] / $stats['total']) * 100, 1).'%' : '0%'"
                    color="purple" />
    </div>

    {{-- Filters --}}
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 gap-3">
        <input type="text" wire:model.debounce.500ms="search"
               placeholder="Search by name or license..."
               class="w-full md:w-1/3 border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-indigo-200" />

        <select wire:model="statusFilter"
                class="w-full md:w-1/4 border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-indigo-200">
            <option value="">Filter: All</option>
            <option value="paid">Paid</option>
            <option value="unpaid">Unpaid</option>
        </select>
    </div>

    {{-- Companies Table --}}
    <div class="overflow-x-auto rounded-lg shadow border mt-4">
        <table class="w-full table-auto text-sm text-left">
            <thead class="bg-gray-100 border-b text-gray-600">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Paid-Up Year</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($companies as $index => $company)
                    <tr>
                        <td class="px-4 py-2">{{ $companies->firstItem() + $index }}</td>
                        <td class="px-4 py-2">{{ $company->name }}</td>
                        <td class="px-4 py-2">{{ $company->category }}</td>
                        <td class="px-4 py-2">{{ $company->paid_up_year ?? '—' }}</td>
                        <td class="px-4 py-2">
                            @if ($company->paid_up_year == $selectedYear)
                                <span class="text-green-600 font-semibold">✅ Paid</span>
                            @else
                                <span class="text-red-500 font-semibold">❌ Unpaid</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            @if ($company->paid_up_year == $selectedYear)
                                <button wire:click="revokePayment({{ $company->id }})"
                                        class="text-orange-600 hover:underline text-sm">Revoke</button>
                            @else
                                <button wire:click="markAsPaid
                                ({{ $company->id }})"
                                        class="text-green-600 hover:underline text-sm">Mark Paid</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No companies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="p-4">
            {{ $companies->links() }}
        </div>
    </div>
</div>
