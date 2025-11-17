<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class ManageDocuments extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategory = 'all';
    public $selectedVisibility = 'all';
    public $confirmingDelete = null;

    protected $paginationTheme = 'tailwind';
    protected $listeners = ['documentUpdated' => '$refresh'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingSelectedCategory() { $this->resetPage(); }
    public function updatingSelectedVisibility() { $this->resetPage(); }

    public function deleteDocument($id)
    {
        $doc = Document::findOrFail($id);
        Storage::delete($doc->file_path);
        $doc->delete();
        session()->flash('success', 'Document deleted successfully.');
    }

    public function render()
    {
        $query = Document::query();

        if ($this->selectedCategory !== 'all') {
            $query->where('category', $this->selectedCategory);
        }

        if ($this->selectedVisibility !== 'all') {
            $query->where('visibility', $this->selectedVisibility);
        }

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        $documents = $query->latest()->paginate(10);
        $categories = Document::select('category')->distinct()->pluck('category')->filter()->values();

        return view('livewire.admin.manage-documents', [
            'documents' => $documents,
            'categories' => $categories,
        ]);
    }
}