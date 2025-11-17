<?php

namespace App\Livewire\Company;

use Livewire\Component;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;


class CompanyCertificate extends Component
{
    public $certificate;

    public function mount()
    {
        if (!Auth::check() || !Auth::user()->company_id) {
            abort(403, 'Unauthorized or no company associated.');
        }

        // Optional: Restrict to admins (adjust based on your role logic)
        // if (Auth::user()->role !== 'admin') {
        //     abort(403, 'Only admins can access certificates.');
        // }

        $companyId = Auth::user()->company_id;

        $this->certificate = Certificate::where('company_id', $companyId)
            ->where('status', 'valid')
            ->latest()
            ->first();
    }

    public function download(): StreamedResponse
    {
        if (!Auth::check()) {
            abort(403, 'User not authenticated.');
        }

        if (! $this->certificate) {
            abort(404, 'Certificate not found.');
        }

        if ($this->certificate->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized download attempt.');
        }

        $filePath = $this->certificate->file_path;

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Certificate file is missing.');
        }

        // Dynamic file name
        $fileName = 'certificate-' . $this->certificate->id . '-' . now()->format('Ymd') . '.pdf';

        // Log download attempt
        Log::info('Certificate downloaded', [
            'certificate_id' => $this->certificate->id,
            'user_id' => Auth::id(),
        ]);

        return Storage::disk('public')->download($filePath, $fileName);
    }

    public function render()
    {
        return view('livewire.company.member-certificate');
    }
}
