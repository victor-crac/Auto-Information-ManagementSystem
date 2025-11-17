<div class="container mx-auto p-4">
    @if($invoice)
        <h2 class="text-2xl font-bold mb-4">Invoice Details</h2>
        <p>ID: {{ $invoice->id }}</p>
        <p>Status: {{ ucfirst($invoice->status) }}</p>
        <p>Created: {{ $invoice->created_at->format('d M Y') }}</p>
        <button wire:click="download" class="bg-blue-500 text-white px-4 py-2 rounded">Download Invoice</button>
    @else
        <p class="text-red-500">No pending invoice available.</p>
    @endif
</div>
