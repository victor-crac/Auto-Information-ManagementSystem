<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function verify(Request $request, $uuid)
    {
        try {
            $certificate = Certificate::where('uuid', $uuid)
                ->with('company')
                ->firstOrFail();

            if ($certificate->status !== 'valid' || $certificate->expires_on < now()) {
                return view('certificates.verify', [
                    'certificate' => $certificate,
                    'message' => 'This certificate is not valid or has expired.',
                    'isValid' => false,
                ]);
            }

            return view('livewire.certificates.verify', [
                'certificate' => $certificate,
                'message' => 'Certificate verified successfully.',
                'isValid' => true,
            ]);
            
        } catch (\Exception $e) {
            \Log::error("Certificate verification failed for UUID {$uuid}: {$e->getMessage()}");
            return view('certificates.verify', [
                'certificate' => null,
                'message' => 'Certificate not found or invalid.',
                'isValid' => false,
            ])->with('error', 'Verification failed.');
        }
    }
}