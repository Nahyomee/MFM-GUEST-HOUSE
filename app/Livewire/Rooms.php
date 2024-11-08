<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Rooms extends Component
{
    use WithPagination;

    public $check_in;
    public $check_out;
    public $gender;
    public $no_of_guests;

    public function mount(Request $request)
    {
        if($request->check_in && $request->check_out){
            $this->check_in = $request->check_in;
            $this->check_out = $request->check_out;
        }
        if($request->gender){
            $this->gender = $request->gender;
        }
        if($request->no_of_guests){
            $this->no_of_guests = $request->no_of_guests;
        }
    }
    public function render()
    {
        $rooms = $this->loadRooms();
        return view('livewire.rooms', compact('rooms'));
    }

    public function loadRooms()
    {
        $rooms = Room::query();
        if($this->no_of_guests){
            $rooms = $rooms->where('capacity', '>=', $this->no_of_guests);
        }
        if($this->gender){
            $rooms = $rooms->where(function (Builder $query) {
                $query->where('gender', $this->gender)
                ->orWhereNull('gender');
            });
        }
        if($this->check_in && $this->check_out){
            $unavailable_rooms = Booking::unavailableRooms($this->check_in, $this->check_out);
            $rooms = $rooms->whereNotIn('id', $unavailable_rooms);
        }

        return $rooms->cursorPaginate(3);
    }
}
