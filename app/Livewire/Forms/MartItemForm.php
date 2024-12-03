<?php

namespace App\Livewire\Forms;

use App\Models\MartItem;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;


class MartItemForm extends Form
{

    use WithFileUploads;
    
    public string $name = '';
    public $quantity = '';
    public string $description = '';
    public $price = '';

    public $image = '';

    public ?MartItem $item;
    
    
    public function store()
    {

        $validated = $this->validate([
            'image' => ['nullable', 'image', 'max:4096'],
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:10'],
        ],  [
            'image.max' => ['Max. image size is 4MB']
        ]);
        $slug = Str::slug($validated['name']);
        
        $item = MartItem::create($validated);
        if($item){
            if($this->image != ''){
                $image = $validated['image'];
                $filename = $slug.'.'.$image->getClientOriginalExtension();
                $image->storeAs('items', $filename, 'public');
                $item->image = $filename;
                $item->save();
            }
            $this->reset();
            return true;
        }
        return false;
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:10'],
            'image' => ['nullable', 'image', 'max:4096'],
        ],  [
            'image.max' => ['Max. image size is 4MB']
        ]);

        $item = $this->item->update($this->except('image'));
        if($item){
            if($this->image != ''){
                $slug = Str::slug($this->item->name);
                $image = $validated['image'];
                $filename = $slug.'.'.$image->getClientOriginalExtension();
                if(Storage::disk('public')->exists('items/'.$this->item->image)){
                    Storage::disk('public')->delete('items/'.$this->item->image);
                }
                $image->storeAs('items', $filename, 'public');
                $this->item->image = $filename;
                $this->item->save();

            }
            return true;
        }
        return false;
    }
    public function setItem(MartItem $item)
    {
        $this->item = $item;
        $this->name = $item->name;
        $this->quantity = $item->quantity;
        $this->price = (int)$item->price;
        $this->description = $item->description;
    }
}
