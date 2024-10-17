<?php

namespace App\Livewire\Admin\Rooms;

use App\Livewire\Forms\DiscountForm;
use App\Models\Discount as ModelsDiscount;
use App\Models\RoomType;
use Livewire\Attributes\On;
use Livewire\Component;

class Discount extends Component
{
    public DiscountForm $form;

    public ?ModelsDiscount $discount;

    public function render()
    {
        $room_types = RoomType::all();
        return view('livewire.admin.rooms.discount', compact('room_types'));
    }

    //room type id is only unique when there's an active discount with that type

    public function addDiscount()
    {
        $this->authorize('create', ModelsDiscount::class);
        if($this->form->store()){
            $this->dispatch('closeAddDiscountModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Discount created.');

        }
        else{
           flash()->error('Error creating discount.');
        }
    }

    #[On(event: 'edit-discount')]
    public function setEditModal($id)
    {
        $this->discount = ModelsDiscount::findOrFail($id);
        $this->form->setDiscount($this->discount);
        $this->dispatch('openEditDiscountModal');
    }
    
    public function updateDiscount()
    {
        $this->authorize('update', $this->discount);
        if($this->form->update()){
            flash()->success('Discount updated.');
            $this->form->reset('name');
            $this->dispatch('closeEditDiscountModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating discount.');
        }
        
    }

    public function deleteDiscount(ModelsDiscount $discount)
    {
        $this->authorize("delete", $discount);
        if( $discount->delete() ){
            flash()->success("Discount deleted");
            $this->dispatch('refreshDatatable');

        }else{
            flash()->error("Discount not deleted.");
        }

    }
}
