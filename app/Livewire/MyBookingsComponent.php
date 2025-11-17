<?php

namespace App\Livewire;
use App\Models\PermitBooking;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class MyBookingsComponent extends Component
{

    public function cancel($bookingId)
    {
        $booking = PermitBooking::where('id', $bookingId)
            ->where('company_id', Auth::user()->company_id)
            ->where('status', 'booked')
            ->firstOrFail();

        $booking->update(['status' => 'cancelled']);

        // Reallocate permits
        $booking->permitBatch->increment('remaining_quantity', $booking->quantity);

        session()->flash('message', 'Booking cancelled and permits released.');
    }
    public function render()
    {

        $bookings = PermitBooking::with('permitBatch')
            ->where('company_id', Auth::user()->company_id)
            ->latest()
            ->get();
        return view('livewire.my-bookings-component',
    [
            'bookings' => $bookings,
        ]);
    }
}
