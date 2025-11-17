<?php

namespace App\Livewire\Company;

use Livewire\Component;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;

class CompanyInvoice extends Component
{
    public $invoice;

    public function mount()
    {
        if (!Auth::check() || !Auth::user()->company_id) {
            abort(403, 'Unauthorized or no company associated.');
        }

        $companyId = Auth::user()->company_id;

        $this->invoice = Invoice::where('company_id', $companyId)
            ->where('status', 'pending') // Adjust status as needed
            ->latest()
            ->first();
    }

    public function download(): StreamedResponse
    {
        if (!Auth::check()) {
            abort(403, 'User not authenticated.');
        }

        if (!$this->invoice) {
            abort(404, 'Invoice not found.');
        }

        if ($this->invoice->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized download attempt.');
        }

        $filePath = $this->invoice->file_path;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Invoice file is missing.');
        }

        // Dynamic file name
        $fileName = 'invoice-' . $this->invoice->id . '-' . now()->format('Ymd') . '.pdf';

        // Log download attempt
        Log::info('Invoice downloaded', [
            'invoice_id' => $this->invoice->id,
            'user_id' => Auth::id(),
        ]);

        return Storage::disk('public')->download($filePath, $fileName);
    }

    public function render()
    {
        return view('livewire.company.member-invoice');
    }
}
