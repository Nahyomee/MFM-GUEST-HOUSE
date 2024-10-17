<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Hostel extends Component
{
  
    public function deleteRoom(Room $room)
    {
        $this->authorize("delete", $room);
        //delete images
        foreach ($room->images as $image) {
            if(Storage::disk('public')->exists('rooms/'.$image->image)){
                Storage::disk('public')->delete('rooms/'.$image->image);
            }
            $image->delete();
        }
        if( $room->delete() ){
            flash()->success("Room deleted");
            $this->dispatch('refreshDatatable');

        }else{
            flash()->error("Room not deleted.");
        }

    }
}
