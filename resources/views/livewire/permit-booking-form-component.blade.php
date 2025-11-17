<div>
    <h1 class="text-2xl font-bold mb-4">Book Permits - {{ ucfirst($batch->type) }}</h1>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-4 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-4">
        <div>
            <label for="quantity" class="block font-semibold">Quantity</label>
            <input type="number" wire:model="quantity" id="quantity" min="1" max="{{ $batch->max_per_member }}" class="border p-2 w-full" />
            @error('quantity') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="preferred_sector" class="block font-semibold">Preferred Sector</label>
            <input type="text" wire:model="preferred_sector" id="preferred_sector" class="border p-2 w-full" />
            @error('preferred_sector') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="preferred_date" class="block font-semibold">Preferred Date</label>
            <input type="date" wire:model="preferred_date" id="preferred_date" class="border p-2 w-full" />
            @error('preferred_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="notes" class="block font-semibold">Notes (optional)</label>
            <textarea wire:model="notes" id="notes" class="border p-2 w-full"></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Confirm Booking
        </button>
    </form>
</div>
