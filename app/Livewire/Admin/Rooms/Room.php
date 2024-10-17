<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room as ModelsRoom;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Room extends Component
{

    public function deleteRoom(ModelsRoom $room)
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
