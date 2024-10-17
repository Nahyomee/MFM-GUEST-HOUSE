<?php

namespace App\Livewire\Forms;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\Form;
use Illuminate\Support\Str;

class RoomForm extends Form
{
    use WithFileUploads;
    
    public string $name = '';
    public $capacity = '';
    public string $description = '';
    public string $facility = '';
    public $room_type = '';
    public $price = '';
    public $room_no = '';

    public $gender = '';
    public $images = [];

    public ?Room $room;

    public $type = 'room';

    
    
    public function store()
    {
        $validated = $this->validate([
            'room_type' => ['required', Rule::in(RoomType::all()->pluck('id')->toArray())],
            'name' => ['required', 'string', 'max:255', 'unique:rooms'],
            'room_no' => ['required', 'string', 'max:255', 'unique:rooms'],
            'capacity' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'facility' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:10'],
            'gender' => [Rule::requiredIf($this->type == 'hostel'), 'nullable', 'in:male,female'],
            'images' => ['required'],
            'images.*' => ['required', 'image', 'max:4096'],
        ],  [
            'images.*.max' => ['Max. image size is 4MB']
        ]);

        $slug = Str::slug($validated['name']);
        
        $room = Room::create($validated + ['room_type_id' => $this->room_type]);
        if($room){
            if(!empty($this->images)){
                foreach ($this->images as $key => $image) {
                    $filename = $slug.$key.'.'.$image->getClientOriginalExtension();
                    $image->storeAs('rooms', $filename, 'public');
                    $room->images()->create(['image' => $filename]);
                }
            }
            $this->reset();
            $this->images = [];
            return true;
        }
        return false;
    }

    public function update()
    {
        //dd($this->all());
        $validated = $this->validate([
            'room_type' => ['required', Rule::in(RoomType::all()->pluck('id')->toArray())],
            'name' => ['required', 'string', 'max:255', Rule::unique('rooms')->ignore($this->room)],
            'room_no' => ['required', 'string', 'max:255', Rule::unique('rooms')->ignore($this->room)],
            'capacity' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'facility' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:10'],
            'gender' => [Rule::requiredIf($this->type == 'hostel'),'nullable', 'in:male,female'],
            'images' => ['nullable'],
            'images.*' => ['nullable', 'image', 'max:4096'],
        ],  [
            'images.*.max' => ['Max. image size is 4MB']
        ]);
        $slug = Str::slug($validated['name']);
        
        $room = $this->room->update($validated + ['room_type_id' => $this->room_type]);
        if($room){
            if(count($this->images) > 0){
                $count = $this->room->images->count();
                foreach ($this->images as $key => $image) {
                    $filename = $slug.$key+$count.'.'.$image->getClientOriginalExtension();
                    $image->storeAs('rooms', $filename, 'public');
                    $this->room->images()->create(['image' => $filename]);
                }
            }
            $this->reset();
            $this->images = [];
            return true;
        }
        return false;
    }


    public function setRoom(Room $room)
    {
        $this->room = $room;
        $this->room_type = $room->room_type_id;
        $this->name = $room->name;
        $this->room_no = $room->room_no;
        $this->price = (int)$room->price;
        $this->capacity = $room->capacity;
        $this->facility = $room->facility;
        $this->description = $room->description;
        $this->gender = $room->gender;
    }
}
