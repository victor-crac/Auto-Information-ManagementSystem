<?php

namespace App\Livewire\Company;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class Register extends Component
{

     public $eventId;
    public $event;
    public $participants = '';

    public function mount($eventId)
    {
        $this->eventId = $eventId;
        $this->event = Event::findOrFail($eventId);
    }

    public function save()
    {
        $this->validate([
            'participants' => 'required|string|min:3',
        ]);

        $company = Auth::user()->company;

        // prevent duplicate registration
        $exists = EventRegistration::where('event_id', $this->eventId)
            ->where('company_id', $company->id)
            ->exists();

        if ($exists) {
            session()->flash('error', 'You have already registered for this event.');
            return;
        }

        EventRegistration::create([
            'event_id' => $this->eventId,
            'company_id' => $company->id,
            'participants' => array_map('trim', explode(',', $this->participants)),
            'status' => 'pending',
        ]);

        session()->flash('success', 'You have been registered. Await confirmation.');
        $this->reset('participants');
    }


    public function render()
    {
        return view('livewire.company.register');
    }
}
