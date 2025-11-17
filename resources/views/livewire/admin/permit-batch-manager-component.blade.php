<div class="p-6 max-w-6xl mx-auto">

    @if (session()->has('message'))
        <div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded p-3">
            {{ session('message') }}
        </div>
    @endif

    <h2 class="text-xl font-bold mb-4">{{ $editMode ? 'Edit Permit Batch' : 'Create New Permit Batch' }}</h2>

    <form wire:submit.prevent="{{ $editMode ? 'updateBatch' : 'createBatch' }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-4 rounded shadow mb-8">

        <div>
            <label class="block text-sm font-semibold mb-1">Permit Type</label>
            <select wire:model="type" class="w-full border p-2 rounded">
                <option value="gorilla">Gorilla</option>
                <option value="birding">Birding</option>
                <option value="filming">Filming</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Total Quantity</label>
            <input type="number" wire:model="total_quantity" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Remaining Quantity</label>
            <input type="number" wire:model="remaining_quantity" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Max Per Member</label>
            <input type="number" wire:model="max_per_member" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Valid From</label>
            <input type="date" wire:model="valid_from" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Valid Until</label>
            <input type="date" wire:model="valid_until" class="w-full border p-2 rounded">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-1">Price</label>
            <input type="number" step="0.01" wire:model="price" class="w-full border p-2 rounded">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-1">Notes</label>
            <textarea wire:model="notes" rows="3" class="w-full border p-2 rounded"></textarea>
        </div>

        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                {{ $editMode ? 'Update Batch' : 'Create Batch' }}
            </button>
            @if ($editMode)
                <button type="button" wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
            @endif
        </div>
    </form>

    <h2 class="text-lg font-bold mb-2">Existing Permit Batches</h2>

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left text-sm">
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Total</th>
                <th class="p-2 border">Remaining</th>
                <th class="p-2 border">Valid</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($batches as $batch)
                <tr class="border-b">
                    <td class="p-2">{{ ucfirst($batch->type) }}</td>
                    <td class="p-2">{{ $batch->total_quantity }}</td>
                    <td class="p-2">{{ $batch->remaining_quantity }}</td>
                    <td class="p-2">{{ $batch->valid_from }} → {{ $batch->valid_until }}</td>
                    <td class="p-2">UGX {{ number_format($batch->price) }}</td>
                    <td class="p-2 flex gap-2">
                        <button wire:click="editBatch({{ $batch->id }})" class="text-blue-600 hover:underline">Edit</button>
                        <button wire:click="deleteBatch({{ $batch->id }})" class="text-red-600 hover:underline" onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500 italic">No permit batches found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
