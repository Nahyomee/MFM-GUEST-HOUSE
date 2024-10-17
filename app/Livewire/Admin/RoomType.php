<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\RoomTypeForm;
use App\Models\RoomType as ModelsRoomType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class RoomType extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title('Room Types')]

    public RoomTypeForm $form;

    public ?ModelsRoomType $type;

    public function addType()
    {
        $this->authorize('create', ModelsRoomType::class);
        if($this->form->store()){
            $this->dispatch('closeAddTypeModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Room type created.');

        }
        else{
           flash()->error('Error creating room type.');
        }
    }

    public function deleteType(ModelsRoomType $type)
    {

        $this->authorize('delete', $type);
        //check for room
        if($type->activeDiscounts->count() > 0){
            flash()->error('This room type has a discount applied. Remove it to delete successfully.');

        }
        elseif($type->rooms->count() > 0){
            flash()->error('Some rooms have this as their room type. Remove them to delete successfully.');

        }
        else{
            if($type->delete()){
                    flash()->success('Room type deleted');
                    $this->dispatch('refreshDatatable');
            }
            else{
                flash()->error('Room type not deleted');
            } 

        }
            
        
    } 

    #[On(event: 'edit-type')]
    public function setEditModal($id)
    {
        $this->type = ModelsRoomType::findOrFail($id);
        $this->form->setType($this->type);
        $this->dispatch('openEditTypeModal');
    }

    public function updateType()
    {
        $this->authorize('update', $this->type);
        if($this->form->update()){
            flash()->success('Room type updated.');
            $this->form->reset('name');
            $this->dispatch('closeEditTypeModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating room type.');
        }
        
    }
}
