<div class="max-w-3xl mx-auto p-6 bg-white dark:bg-gray-900 rounded shadow text-gray-800 dark:text-gray-100">
    <h2 class="text-2xl font-bold mb-4">Upload Document</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-900 dark:bg-green-700 dark:text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block font-medium mb-1">Title</label>
            <input wire:model="title" type="text" class="w-full border rounded p-2 dark:bg-gray-800 dark:border-gray-700">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Category</label>
            <input wire:model="category" type="text" class="w-full border rounded p-2 dark:bg-gray-800 dark:border-gray-700">
        </div>

        <div>
            <label class="block font-medium mb-1">Visibility</label>
            <select wire:model="visibility" class="w-full border rounded p-2 dark:bg-gray-800 dark:border-gray-700">
                <option value="public">Public</option>
                <option value="restricted">Restricted (select companies below)</option>
            </select>
        </div>

        @if ($visibility === 'restricted')
        <div>
            <label class="block font-medium mb-1">Select Companies</label>
            <select wire:model="selectedCompanies" multiple class="w-full border rounded p-2 h-40 dark:bg-gray-800 dark:border-gray-700">
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div>
            <label class="block font-medium mb-1">Upload File</label>
            <input wire:model="file" type="file" class="w-full border rounded p-2 dark:bg-gray-800 dark:border-gray-700">
            @error('file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Upload Document
        </button>
    </form>
</div>
