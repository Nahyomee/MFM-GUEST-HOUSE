<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\MartItemForm;
use App\Models\MartItem as ModelsMartItem;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

class MartItem extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.admin')]
    #[Title('Mini Mart')]

    public MartItemForm $form;

    public ?ModelsMartItem $item;

    public function addItem()
    {
        $this->authorize('create', ModelsMartItem::class);
        if($this->form->store()){
            $this->dispatch('closeAddMartModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Item created.');

        }
        else{
           flash()->error('Error creating item.');
        }
    }

    public function deleteItem(ModelsMartItem $item)
    {
        $this->authorize('delete', $item);
        if(Storage::disk('public')->exists('items/'.$item->image)){
            Storage::disk('public')->delete('items/'.$item->image);
        }
        if($item->delete()){
                flash()->success('Item deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Item not deleted');
        }
        
    }

    #[On('edit-mart')]
    public function setEditModal($id)
    {
        $this->item = ModelsMartItem::findOrFail($id);
        $this->form->setItem($this->item);
        $this->dispatch('openEditMartModal');
    }

    public function updateItem()
    {
        $this->authorize('update', $this->item);
        if($this->form->update()){
            flash()->success('Item updated.');
            $this->form->reset('name', 'quantity', 'price', 'description', 'image');
            $this->dispatch('closeEditMartModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating item.');
        }
        
    }
}
