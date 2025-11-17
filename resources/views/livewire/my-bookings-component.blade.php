<div>
    <h1 class="text-2xl font-bold mb-4">My Bookings</h1>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-4 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2">Type</th>
                <th class="px-4 py-2">Sector</th>
                <th class="px-4 py-2">Date</th>
                <th class="px-4 py-2">Qty</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ ucfirst($booking->permitBatch->type) }}</td>
                    <td class="px-4 py-2">{{ $booking->preferred_sector }}</td>
                    <td class="px-4 py-2">{{ $booking->preferred_date->format('M d, Y') }}</td>
                    <td class="px-4 py-2">{{ $booking->quantity }}</td>
                    <td class="px-4 py-2">
                        <span class="{{ $booking->status === 'booked' ? 'text-green-700' : 'text-red-600' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        @if($booking->status === 'booked')
                            <button wire:click="cancel({{ $booking->id }})" class="bg-red-600 text-white px-3 py-1 rounded">
                                Cancel
                            </button>
                        @else
                            <span class="text-sm text-gray-500 italic">No action</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">You have no bookings yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
