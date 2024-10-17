<?php

namespace App\Livewire\Forms;

use App\Models\Discount;
use App\Models\RoomType;
use Carbon\Carbon;
use Closure;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DiscountForm extends Form
{
    public string $name = '';
    public $percentage = '';
    public  $start_date = '';
    public  $end_date = '';
    public  $room_type = '';

    public ?Discount $discount;
    
    
    public function store()
    {
        $validated = $this->validate([
            'room_type' => ['required', 
                            Rule::in(RoomType::all()->pluck('id')->toArray()), 
                            function (string $attribute, mixed $value, Closure $fail) {
                                //check if any active discounts are in room type
                                $active = RoomType::find($value)->activeDiscounts()->count();
                                if ($active > 0) {
                                    $fail("The {$attribute} already has an active discount running.");
                                }
                            }
                        ],
            'name' => ['required', 'string', 'max:255', 'unique:discounts'],
            'percentage' => ['required', 'numeric', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],

        ]);

        
        $discount = Discount::create($validated + ['room_type_id' => $validated['room_type']]);
        if($discount){
            $this->reset();
            return true;
        }
        return false;
    }

    public function update()
    {
        $validated = $this->validate([
            'room_type' => ['required', 
                            Rule::in(RoomType::all()->pluck('id')->toArray()),
                            function (string $attribute, mixed $value, Closure $fail) {
                                //check if any active discounts are in room type
                                $active = RoomType::find($value)->activeDiscounts();
                                if ($active->count() > 0 && $active->first()->id != $this->discount->id) { //confirm you're not editing the active discount
                                    //check if the date falls in a way that makes it active, if it does show error
                                    $start = Carbon::createFromDate($this->start_date);
                                    $end = Carbon::createFromDate($this->end_date);
                                    if(Carbon::now()->between($start, $end)){
                                        $fail("The {$attribute} already has an active discount running.");
                                    }
                                }
                            }
                        ],
            'name' => ['required', 'string', 'max:255', Rule::unique('discounts')->ignore($this->discount->id)],
            'percentage' => ['required', 'numeric', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $discount = $this->discount->update($validated);
        if($discount){
            return true;
        }
        return false;
    }
    public function setDiscount(Discount $discount)
    {
        $this->discount = $discount;
        $this->room_type = $discount->room_type_id;
        $this->name = $discount->name;
        $this->percentage = $discount->percentage;
        $this->start_date = $discount->start_date;
        $this->end_date = $discount->end_date;
    }
}
