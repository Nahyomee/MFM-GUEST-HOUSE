<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\Room;
use Livewire\Component;

class Rooms extends Component
{
    public function render()
    {
        //available rooms
        $available_rooms = Room::with('type')
                ->available()->limit(4)->get();
        return view('livewire.admin.dashboard.rooms', compact('available_rooms'));
    }
}
