<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Manage Documents</h1>

    @if (session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-700 text-green-900 dark:text-white px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-4 mb-6">
        <input
            wire:model.debounce.300ms="search"
            type="text"
            placeholder="Search by title..."
            class="w-full md:w-1/3 p-2 border rounded dark:bg-gray-800 dark:border-gray-700 dark:text-white"
        >

        <select
            wire:model="selectedCategory"
            class="w-full md:w-1/4 p-2 border rounded dark:bg-gray-800 dark:border-gray-700 dark:text-white"
        >
            <option value="all">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
            @endforeach
        </select>

        <select
            wire:model="selectedVisibility"
            class="w-full md:w-1/4 p-2 border rounded dark:bg-gray-800 dark:border-gray-700 dark:text-white"
        >
            <option value="all">All Visibilities</option>
            <option value="public">Public</option>
            <option value="restricted">Restricted</option>
        </select>
    </div>

    <div class="overflow-x-auto bg-white dark:bg-gray-900 border dark:border-gray-700 rounded">
        <table class="w-full table-auto">
            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Visibility</th>
                    <th class="px-4 py-2">Uploaded</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    <tr class="border-t dark:border-gray-700">
                        <td class="px-4 py-2 text-gray-800 dark:text-white">{{ $doc->title }}</td>
                        <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ $doc->category ?? 'Uncategorized' }}</td>
                        <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ ucfirst($doc->visibility) }}</td>
                        <td class="px-4 py-2 text-gray-500 dark:text-gray-400 text-sm">{{ $doc->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a
                                href="{{ asset('storage/' . $doc->file_path) }}"
                                target="_blank"
                                class="text-blue-600 hover:underline dark:text-blue-400"
                            >View</a>

                            <a
                                href="{{ asset('storage/' . $doc->file_path) }}"
                                download
                                class="text-green-600 hover:underline dark:text-green-400"
                            >Download</a>

                            <button
                                wire:click="$emit('openEditModal', {{ $doc->id }})"
                                class="text-yellow-600 hover:underline dark:text-yellow-400"
                            >Edit</button>

                            <button
                                wire:click="deleteDocument({{ $doc->id }})"
                                class="text-red-600 hover:underline dark:text-red-400"
                            >Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-600 dark:text-gray-300">
                            No documents found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $documents->links() }}
    </div>

    {{-- @livewire('admin.edit-document-modal') --}}
</div>
