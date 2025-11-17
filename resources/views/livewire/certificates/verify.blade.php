<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Certificate Verification</h1>
    <p><strong>Certificate Number:</strong> {{ $certificate->certificate_number }}</p>
    <p><strong>Company:</strong> {{ $certificate->company->name }}</p>
    <p><strong>Status:</strong> {{ ucfirst($certificate->status) }}</p>
    <p><strong>Issued On:</strong> {{ $certificate->issued_on->format('d M Y') }}</p>
    <p><strong>Expires On:</strong> {{ $certificate->expires_on->format('d M Y') }}</p>
</div>
