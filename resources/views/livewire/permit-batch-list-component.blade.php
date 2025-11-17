<div>
    <h1 class="text-2xl font-bold mb-4">Available Permits</h1>
    <p class="text-sm text-gray-600 mb-6">
        You can book permits available for the months specified in each batch below.
    </p>

    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2">Type</th>
                <th class="px-4 py-2">Valid From</th>
                <th class="px-4 py-2">Valid Until</th>
                <th class="px-4 py-2">Remaining</th>
                <th class="px-4 py-2">Price</th>
                <th class="px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permitBatches as $batch)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ ucfirst($batch->type) }}</td>
                    {{-- <td class="px-4 py-2">{{ $batch->valid_from->format('M d, Y') }}</td>
                    <td class="px-4 py-2">{{ $batch->valid_until->format('M d, Y') }}</td> --}}
                    <td class="px-4 py-2">{{ $batch->remaining_quantity }}</td>
                    <td class="px-4 py-2">${{ number_format($batch->price, 2) }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('permits.book', $batch->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Book Now
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No active permits available at the moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
