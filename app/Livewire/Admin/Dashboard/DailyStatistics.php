<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\Booking;
use App\Models\Room;
use Livewire\Attributes\On;
use Livewire\Component;

class DailyStatistics extends Component
{
    public $availableRoom = 0;
    public $occupied = 0;

    public $todayCheckIn = 0;
    public $todayCheckOut = 0;


    public function render()
    {
        $this->availableRoom = Room::available()->count();
        $this->occupied = Room::occupied()->count(); 
        $this->todayCheckIn = Booking::todayCheckIn()->count();
        $this->todayCheckOut = Booking::todayCheckOut()->count();
        return view('livewire.admin.dashboard.daily-statistics');
    }

    #[On('room-change')]
    public function RoomChanged()
    {
        $this->availableRoom = Room::available()->count();
        $this->occupied = Room::occupied()->count(); 
        $this->todayCheckIn = Booking::todayCheckIn()->count();
        $this->todayCheckOut = Booking::todayCheckOut()->count();

    }
}
