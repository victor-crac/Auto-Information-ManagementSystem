<?php

namespace App\Livewire\Admin;
use Livewire\Component;
use App\Models\PermitBatch;
use Illuminate\Support\Facades\Validator;

class PermitBatchManagerComponent extends Component
{
    public $batches;

    public $batchId;
    public $type = 'gorilla';
    public $total_quantity;
    public $remaining_quantity;
    public $notes;
    public $valid_from;
    public $valid_until;
    public $price;
    public $max_per_member = 5;

    public $editMode = false;

    public function mount()
    {
        $this->loadBatches();
    }

    public function loadBatches()
    {
        $this->batches = PermitBatch::latest()->get();
    }

    public function resetForm()
    {
        $this->reset(['batchId', 'type', 'total_quantity', 'remaining_quantity', 'notes', 'valid_from', 'valid_until', 'price', 'max_per_member', 'editMode']);
        $this->type = 'gorilla';
        $this->max_per_member = 5;
    }

    public function createBatch()
    {
        $this->validateFields();

        PermitBatch::create($this->getValidatedData());

        session()->flash('message', 'Permit batch created successfully.');

        $this->resetForm();
        $this->loadBatches();
    }

    public function editBatch($id)
    {
        $batch = PermitBatch::findOrFail($id);

        $this->batchId = $batch->id;
        $this->type = $batch->type;
        $this->total_quantity = $batch->total_quantity;
        $this->remaining_quantity = $batch->remaining_quantity;
        $this->notes = $batch->notes;
        $this->valid_from = $batch->valid_from;
        $this->valid_until = $batch->valid_until;
        $this->price = $batch->price;
        $this->max_per_member = $batch->max_per_member;

        $this->editMode = true;
    }

    public function updateBatch()
    {
        $this->validateFields();

        $batch = PermitBatch::findOrFail($this->batchId);
        $batch->update($this->getValidatedData());

        session()->flash('message', 'Permit batch updated successfully.');

        $this->resetForm();
        $this->loadBatches();
    }

    public function deleteBatch($id)
    {
        PermitBatch::findOrFail($id)->delete();

        session()->flash('message', 'Permit batch deleted successfully.');
        $this->loadBatches();
    }

    protected function validateFields()
    {
        Validator::make([
            'type' => $this->type,
            'total_quantity' => $this->total_quantity,
            'remaining_quantity' => $this->remaining_quantity,
            'valid_from' => $this->valid_from,
            'valid_until' => $this->valid_until,
            'price' => $this->price,
            'max_per_member' => $this->max_per_member,
        ], [
            'type' => 'required|in:gorilla,birding,filming',
            'total_quantity' => 'required|integer|min:1',
            'remaining_quantity' => 'required|integer|min:0|lte:total_quantity',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
            'price' => 'required|numeric|min:0',
            'max_per_member' => 'required|integer|min:1',
        ])->validate();
    }

    protected function getValidatedData()
    {
        return [
            'type' => $this->type,
            'total_quantity' => $this->total_quantity,
            'remaining_quantity' => $this->remaining_quantity,
            'valid_from' => $this->valid_from,
            'valid_until' => $this->valid_until,
            'price' => $this->price,
            'max_per_member' => $this->max_per_member,
            'notes' => $this->notes,
        ];
    }

    public function render()
    {
        return view('livewire.admin.permit-batch-manager-component');
    }
}
