<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class Rooms extends Component
{
    use WithPagination;
    public function render()
    {
        $rooms = Room::cursorPaginate(3);
        return view('livewire.rooms', compact('rooms'));
    }
}
