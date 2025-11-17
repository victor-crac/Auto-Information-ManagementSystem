<?php

namespace App\Livewire\Company;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Documents extends Component
{
    public $documents;
    public $selectedCategory = 'all';
    public $categories = [];

    public function mount()
    {
        if (!Auth::check() || !Auth::user()->company_id) {
            abort(403, 'Unauthorized or no company associated.');
        }

        $companyId = Auth::user()->company_id;

        $this->categories = Document::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->where(function ($query) use ($companyId) {
                $query->where('visibility', 'public')
                    ->orWhere(function ($q) use ($companyId) {
                        $q->where('visibility', 'restricted')
                            ->whereJsonContains('company_ids', $companyId);
                    });
            })
            ->pluck('category')
            ->toArray();

        $this->fetchDocuments($companyId);
    }

    public function updatedSelectedCategory()
    {
        $this->fetchDocuments(Auth::user()->company_id);
    }

    public function fetchDocuments($companyId)
    {
        $this->documents = Document::when($this->selectedCategory !== 'all', function ($query) {
                $query->where('category', $this->selectedCategory);
            })
            ->where(function ($query) use ($companyId) {
                $query->where('visibility', 'public')
                    ->orWhere(function ($q) use ($companyId) {
                        $q->where('visibility', 'restricted')
                            ->whereJsonContains('company_ids', $companyId);
                    });
            })
            ->latest()
            ->get();
    }

    public function view($documentId): StreamedResponse
    {
        if (!Auth::check()) {
            abort(403, 'User not authenticated.');
        }

        $document = Document::findOrFail($documentId);

        if (!$this->canAccessDocument($document)) {
            abort(403, 'Unauthorized access to document.');
        }

        $filePath = $document->file_path;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Document file is missing.');
        }

        // Log view attempt
        Log::info('Document viewed', [
            'document_id' => $document->id,
            'user_id' => Auth::id(),
        ]);

        // Return file as inline for viewing in browser
        return response()->stream(function () use ($filePath) {
            echo Storage::disk('public')->get($filePath);
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $this->getFileName($document) . '"',
        ]);
    }

    public function download($documentId): StreamedResponse
    {
        if (!Auth::check()) {
            abort(403, 'User not authenticated.');
        }

        $document = Document::findOrFail($documentId);

        if (!$this->canAccessDocument($document)) {
            abort(403, 'Unauthorized download attempt.');
        }

        $filePath = $document->file_path;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Document file is missing.');
        }

        // Log download attempt
        Log::info('Document downloaded', [
            'document_id' => $document->id,
            'user_id' => Auth::id(),
        ]);

        // Return file for download
        return Storage::disk('public')->download($filePath, $this->getFileName($document));
    }

    private function canAccessDocument(Document $document): bool
    {
        $companyId = Auth::user()->company_id;

        return $document->visibility === 'public' ||
               ($document->visibility === 'restricted' &&
                in_array($companyId, json_decode($document->company_ids, true)));
    }

    private function getFileName(Document $document): string
    {
        // Use document ID and timestamp to create a unique file name
        return 'document-' . $document->id . '-' . now()->format('Ymd') . '.pdf';
    }

    public function render()
    {
        return view('livewire.company.documents');
    }
}
