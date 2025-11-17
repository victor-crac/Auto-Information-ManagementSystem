<div class="max-w-2xl mx-auto bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-4">Create New Event</h2>

    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block text-sm font-medium">Event Title</label>
            <input type="text" wire:model="title" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Event Type</label>
            <select wire:model="type" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                <option value="physical">Physical</option>
                <option value="online">Online</option>
                <option value="hybrid">Hybrid</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Venue (if physical)</label>
            <input type="text" wire:model="venue" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium">Map URL</label>
            <input type="text" wire:model="location_map_url" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium">Slots</label>
            <input type="number" wire:model="slots" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            @error('slots') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Start Date & Time</label>
                <input type="datetime-local" wire:model="start_datetime" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>

            <div>
                <label class="block text-sm font-medium">End Date & Time</label>
                <input type="datetime-local" wire:model="end_datetime" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea wire:model="description" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create Event</button>
        </div>

    </form>
</div>
