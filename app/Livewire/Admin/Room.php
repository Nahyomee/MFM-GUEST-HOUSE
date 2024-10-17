<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\RoomForm;
use App\Models\Room as ModelsRoom;
use App\Models\RoomType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

class Room extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.admin')]
    #[Title(content: 'Rooms')]

    public RoomForm $form;

    public ModelsRoom $room;

    public $modalTitle = 'Add Room';
    public $type = 'room';
    public function render()
    {
        $types = RoomType::all();
        return view('livewire.admin.room', compact('types'));
    }

    public function addRoom()
    {
        $this->authorize('create', ModelsRoom::class);
        if($this->form->store()){
            $this->dispatch('closeAddRoomModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Room created.');

        }
        else{
           flash()->error('Error creating room.');
        }
    }

    #[On(event: 'edit-room')]
    public function setEditModal($id)
    {
        $this->type = 'room';
        $this->form->type = 'room';
        $this->room = ModelsRoom::findOrFail($id);
        $this->form->setRoom($this->room);
        $this->modalTitle = 'Edit Room';
        $this->dispatch('openEditRoomModal');
    }

    #[On(event: 'edit-hostel')]
    public function setEditHostel($id)
    {
        $this->room = ModelsRoom::findOrFail($id);
        $this->type = 'hostel';
        $this->form->type = 'hostel';
        $this->form->setRoom($this->room);
        $this->modalTitle = 'Edit Room';
        $this->dispatch('openEditRoomModal');
    }

    public function updateRoom()
    {
        $this->authorize('update', $this->room);
        if($this->form->update()){
            flash()->success('Room updated.');
            $this->form->reset('room_type_id', 'name', 'room_no', 'price', 'facility', 
            'capacity', 'description', );
            $this->modalTitle = 'Edit Room';
            $this->dispatch('closeEditRoomModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating room.');
        }
        
    }

    #[On(event: 'change-hostel')]
    public function changeToHostel()
    {
        $this->type = 'hostel';
        $this->form->type = 'hostel';
        $room = RoomType::whereIn('name', ['hostel', 'Hostel'])->first();
        $this->form->room_type = $room->id;
        $this->dispatch('openAddRoomModal');
    }

    #[On(event: 'change-room')]
    public function changeToRoom()
    {
        $this->type = 'room';
        $this->form->type = 'room';
        $this->dispatch('openAddRoomModal');
    }
    

}
