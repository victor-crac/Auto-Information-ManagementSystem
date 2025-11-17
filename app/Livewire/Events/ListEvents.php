<?php

namespace App\Livewire\Events;

use Livewire\Component;
use App\Models\Event;

namespace App\Livewire\Events;

use Livewire\Component;
use App\Models\Event;

class ListEvents extends Component
{
    public $events;

    public function mount()
    {
        $this->events = Event::where('start_datetime', '>=', now())
            ->orderBy('start_datetime')
            ->get();
    }

    public function render()
    {
        return view('livewire.events.list-events', [
            'events' => $this->events
        ]);
    }
}
