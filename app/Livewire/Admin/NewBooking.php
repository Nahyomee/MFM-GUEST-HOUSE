<?php

namespace App\Livewire\Admin;

use App\Livewire\Tables\Admin\RoomTable;
use App\Models\Room;
use Livewire\Component;

class NewBooking extends Component
{

    public $room_type = '';
    public $checkin = '';
    public $checkout = '';
    public $gender = '';
    public $guest = '';

    public function render()
    {
        return view('livewire.admin.new-booking');
    }

    public function loadRooms()
    {
        $this->validate([
            'checkin' => ['required_with:checkin','date','after_or_equal:today'],
            'checkout' => ['required_with:checkin', 'date','after_or_equal:checkin'],
        ]);
       $rooms = $this->all();

       $this->dispatch('loadrooms', $rooms)->to(RoomTable::class);
    }
}
