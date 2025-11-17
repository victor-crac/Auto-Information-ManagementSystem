<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Membership Certificate</h2>

    @if($certificate)
        <div class="bg-white shadow rounded-lg p-4">
            <p class="mb-2">
                <span class="font-semibold">Certificate #:</span> {{ $certificate->certificate_number }}
            </p>
            <p class="mb-2">
                <span class="font-semibold">Issued:</span>
                {{ optional($certificate->issued_at)->format('F j, Y') }}
            </p>
            <p class="mb-2">
                <span class="font-semibold">Expires:</span>
                {{ optional($certificate->expires_at)->format('F j, Y') }}
            </p>

            <button wire:click="download"
                class="px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Download Certificate
            </button>
        </div>
    @else
        <p class="text-gray-500">No valid certificate is currently available for your company.</p>
    @endif
</div>
