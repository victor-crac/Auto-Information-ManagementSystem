<?php

namespace App\Exceptions;

use Exception;

class CertificateTemplateNotFoundException extends Exception
{
    /**
     * Report the exception (optional).
     */
    public function report(): void
    {
        // You can add custom logging here if needed
        \Log::error("Certificate Template Not Found: {$this->getMessage()}");
    }

    /**
     * Render the exception into an HTTP response (optional).
     */
    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Certificate Template Missing',
                'message' => $this->getMessage(),
            ], 404);
        }

        return back()->withErrors([
            'certificate' => 'Certificate template could not be found. Contact the admin.',
        ]);
    }
}
