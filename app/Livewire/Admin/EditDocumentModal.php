<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use Livewire\Component;

class EditDocumentModal extends Component
{
    public $showModal = false;
    public $docId;
    public $title;
    public $category;
    public $visibility = 'public';

    protected $listeners = ['openEditModal' => 'loadDocument'];

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'nullable|string|max:255',
        'visibility' => 'required|in:public,restricted',
    ];

    public function loadDocument($id)
    {
        $this->resetErrorBag();
        $this->docId = $id;
        $doc = Document::findOrFail($id);
        $this->title = $doc->title;
        $this->category = $doc->category;
        $this->visibility = $doc->visibility;
        $this->showModal = true;
    }

    public function updateDocument()
    {
        $this->validate();

        $doc = Document::findOrFail($this->docId);
        $doc->update([
            'title' => $this->title,
            'category' => $this->category,
            'visibility' => $this->visibility,
        ]);

        $this->showModal = false;
        $this->dispatch('documentUpdated');
        session()->flash('success', 'Document updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.edit-document-modal');
    }
}