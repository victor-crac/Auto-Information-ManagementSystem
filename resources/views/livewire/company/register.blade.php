<div class="max-w-2xl mx-auto bg-white dark:bg-gray-900 p-6 rounded-lg shadow-md text-gray-900 dark:text-gray-100">

    <h2 class="text-2xl font-bold mb-4">Register for: {{ $event->title }}</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 dark:bg-green-800 dark:text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-white p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium">Names of Representatives (comma separated)</label>
            <textarea wire:model="participants" rows="3"
                class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                placeholder="John Doe, Jane Kalungi, ..."></textarea>
            @error('participants') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Submit Registration
        </button>
    </form>
</div>
