<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PermitBatch;
use App\Models\PermitBooking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class PermitBookingFormComponent extends Component
{


     public PermitBatch $batch;
    public $quantity = 1;
    public $preferred_sector;
    public $preferred_date;
    public $notes;

    public function mount(PermitBatch $batch)
    {
        $this->batch = $batch;
    }

    public function submit()
    {
        $user = Auth::user();
        $company = $user->company;

        $this->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $this->batch->max_per_member],
            'preferred_sector' => ['required', 'string'],
            'preferred_date' => ['required', 'date', 'after_or_equal:' . $this->batch->valid_from, 'before_or_equal:' . $this->batch->valid_until],
        ]);

        if ($this->quantity > $this->batch->remaining_quantity) {
            $this->addError('quantity', 'Not enough permits remaining.');
            return;
        }

        PermitBooking::create([
            'permit_batch_id' => $this->batch->id,
            'company_id' => Auth::user()->company_id,
            'quantity' => $this->quantity,
            'preferred_sector' => $this->preferred_sector,
            'preferred_date' => $this->preferred_date,
            'notes' => $this->notes,
        ]);

        $this->batch->decrement('remaining_quantity', $this->quantity);

        session()->flash('message', 'Permit booking successful!');

        return redirect()->route('permits.my');
    }
    public function render()
    {
        return view('livewire.permit-booking-form-component');
    }
}
