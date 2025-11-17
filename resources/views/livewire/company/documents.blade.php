<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">Company Documents</h2>

    <!-- Category Filter -->
    <div class="mb-4">
        <label for="category" class="block text-sm font-medium text-gray-700">Filter by Category</label>
        <select wire:model="selectedCategory" id="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="all">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}">{{ $category }}</option>
            @endforeach
        </select>
    </div>

    <!-- Documents Table -->
    @if($documents->isEmpty())
        <p class="text-red-500">No documents available for your company.</p>
    @else
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b">Category</th>
                    <th class="py-2 px-4 border-b">Created</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($documents as $document)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $document->id }}</td>
                        <td class="py-2 px-4 border-b">{{ $document->category ?? 'N/A' }}</td>
                        <td class="py-2 px-4 border-b">{{ $document->created_at->format('d M Y') }}</td>
                        <td class="py-2 px-4 border-b flex space-x-2">
                            <button wire:click="view({{ $document->id }})" class="bg-green-500 text-white px-3 py-1 rounded">View</button>
                            <button wire:click="download({{ $document->id }})" class="bg-blue-500 text-white px-3 py-1 rounded">Download</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
