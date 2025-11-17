<?php

namespace App\Livewire;
use Livewire\Component;
use App\Models\Event;

namespace App\Livewire;

use Livewire\Component;
use App\Models\Event;

namespace App\Livewire;

use Livewire\Component;
use App\Models\Event;

class Calendar extends Component
{
    public function render()
    {
        $events = Event::whereNotNull('start_datetime')->get()->map(function ($event) {
            return [
                'title' => $event->title,
                'start' => $event->start_datetime ? $event->start_datetime->format('Y-m-d H:i:s') : null,
                'end'   => $event->end_datetime ? $event->end_datetime->format('Y-m-d H:i:s') : null,
                'url'   => route('events.register', $event->id),
            ];
        })->toArray();

        return view('livewire.calendar', ['events' => $events]);
    }
}

