<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Event;

class CreateEvents extends Component
{




    public string $title = '';
    public string $type = 'physical';
    public ?string $venue = '';
    public ?string $location_map_url = '';
    public int $slots = 0;
    public string $start_datetime = '';
    public string $end_datetime = '';
    public string $description = '';

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:physical,online,hybrid',
            'slots' => 'required|integer|min:1',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after_or_equal:start_datetime',
        ]);

        Event::create([
            'title' => $this->title,
            'type' => $this->type,
            'venue' => $this->venue,
            'location_map_url' => $this->location_map_url,
            'slots' => $this->slots,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Event created successfully!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.create-events');
    }
}
