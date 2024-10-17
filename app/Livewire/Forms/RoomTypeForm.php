<?php

namespace App\Livewire\Forms;

use App\Models\RoomType;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RoomTypeForm extends Form
{
    
    public string $name = '';

    public ?RoomType $type;
    
    
    public function store()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:room_types'],
        ]);

        
        $type = RoomType::create($validated);
        if($type){
            $this->reset();
            return true;
        }
        return false;
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('room_types')->ignore($this->type->id)],
        ]);

        $type = $this->type->update($validated);
        if($type){
            return true;
        }
        return false;
    }
    public function setType(RoomType $type)
    {
        $this->type = $type;
        $this->name = $type->name;
    }
}
