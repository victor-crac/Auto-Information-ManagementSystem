<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Certificates</h1>
        <button
            wire:click="bulkGenerate"
            wire:confirm="Are you sure you want to generate certificates for all eligible companies?"
            class="mt-4 md:mt-0 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-sm transition-all duration-200 flex items-center gap-2"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            Bulk Generate
        </button>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white shadow-md rounded-lg p-4 mb-6 flex flex-col md:flex-row items-center gap-4">
        <input
            wire:model.live="search"
            type="text"
            placeholder="Search certificate or company..."
            class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md p-2 w-full md:w-1/3"
        />
        <select wire:model.live="status"
                class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md p-2 w-full md:w-1/4">
            <option value="all">All Statuses</option>
            <option value="valid">Valid</option>
            <option value="expired">Expired</option>
            <option value="expiring">Expiring Soon</option>
        </select>
        <select wire:model.live="perPage"
                class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md p-2 w-full md:w-1/4">
            <option value="10">10 per page</option>
            <option value="25">25 per page</option>
            <option value="50">50 per page</option>
        </select>
    </div>

    <!-- Bulk Generation Result -->
    @if ($bulkGenerationResult)
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-lg p-4">
            ✅ Generated <strong>{{ $bulkGenerationResult['generated'] }}</strong> certificates.
            @if (!empty($bulkGenerationResult['errors']))
                <div class="mt-2 text-red-600">
                    <p class="font-semibold">Errors:</p>
                    <ul class="list-disc list-inside">
                        @foreach ($bulkGenerationResult['errors'] as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Certificates Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="w-full table-auto text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                <tr>
                    <th class="p-3 cursor-pointer" wire:click="sort('certificate_number')">
                        Certificate #
                        @if ($sortBy === 'certificate_number')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th class="p-3 cursor-pointer" wire:click="sort('company.name')">
                        Company
                        @if ($sortBy === 'company.name')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Issued</th>
                    <th class="p-3">Expires</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($certificates as $certificate)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 font-medium text-gray-800">{{ $certificate->certificate_number }}</td>
                        <td class="p-3">{{ $certificate->company?->name ?? 'N/A' }}</td>
                        <td class="p-3">
                            @php
                                $statusColor = match($certificate->status) {
                                    'expired' => 'bg-red-100 text-red-700',
                                    'valid' => 'bg-green-100 text-green-700',
                                    default => 'bg-yellow-100 text-yellow-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                {{ ucfirst($certificate->status) }}
                            </span>
                        </td>
                        <td class="p-3 text-gray-600">{{ $certificate->issued_on->format('d M Y') }}</td>
                        <td class="p-3 text-gray-600">{{ $certificate->expires_on->format('d M Y') }}</td>
                        <td class="p-3 flex justify-center gap-2">
                            <a href="{{ Storage::disk('public')->url($certificate->file_path) }}"
                               target="_blank"
                               class="text-blue-600 hover:underline">View</a>
                            <a href="{{ route('verify.certificate', $certificate->uuid) }}"
                               target="_blank"
                               class="text-indigo-600 hover:underline">Verify</a>
                            <button
                                wire:click="regenerate({{ $certificate->id }})"
                                wire:confirm="Regenerate this certificate?"
                                class="text-red-600 hover:underline">
                                Regenerate
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            No certificates found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $certificates->links() }}
    </div>
</div>
