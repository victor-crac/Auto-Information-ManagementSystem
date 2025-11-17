<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use App\Models\Company;
use Livewire\Component;
use Livewire\WithFileUploads;


class DocumentUpload extends Component
{

    use WithFileUploads;

    public $title;
    public $category;
    public $visibility = 'public';
    public $file;
    public $selectedCompanies = [];

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'visibility' => 'required|in:public,restricted',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // $path = $this->file->store('documents');
        $path = $this->file->store('documents', 'public');


        Document::create([
            'title' => $this->title,
            'file_path' => $path,
            'category' => $this->category,
            'visibility' => $this->visibility,
            'company_ids' => $this->visibility === 'restricted' ? $this->selectedCompanies : null,
        ]);

        session()->flash('success', 'Document uploaded successfully.');

        $this->reset(['title', 'category', 'visibility', 'file', 'selectedCompanies']);
    }


    public function render()
    {

        $companies = Company::orderBy('name')->get();

        return view('livewire.admin.document-upload', [
            'companies' => $companies,
        ]);

    }
}
