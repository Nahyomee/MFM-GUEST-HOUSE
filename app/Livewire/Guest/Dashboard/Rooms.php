<?php

namespace App\Livewire\Guest\Dashboard;

use App\Models\Booking;
use Livewire\Attributes\On;
use Livewire\Component;

class Rooms extends Component
{
    public $myRooms;
    public function render()
    {
        $this->myRooms = Booking::where('user_id', auth()->user()->id)
            ->whereIn('booked_status', ['checked-in', 'pending'])
            ->orderBy('check_in')->get();
        return view('livewire.guest.dashboard.rooms');
    }

    #[On('room-change')]
    public function RoomChanged()
    {
        $this->myRooms = Booking::where('user_id', auth()->user()->id)
        ->whereIn('booked_status', ['checked-in', 'pending'])
        ->orderBy('check_in')->get();

    }


}
