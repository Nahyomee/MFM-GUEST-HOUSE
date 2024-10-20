<?php

namespace App\Livewire\Forms\Guest;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ReviewForm extends Form
{
    public $description = '';

    public ?Review $review = null;
    public $title = '';

    public $room = '';
    public $message = '';

    public function store()
    {
        $validated = $this->validate([
            'description' => ['required', 'string'],
            'title' => ['required', 'string', 'max:200'],
            'room' => ['required', Rule::in(Booking::where('user_id', auth()->user()->id)
            ->where('booked_status', 'checked-in')->pluck('room_id'))]
        ]);
        
        $review = Review::create($validated + [
            'user_id' => auth()->user()->id,
            'room_id' => $validated['room'],

        ]);

        if($review){
            $this->reset();
            return true;
        } else {
            $this->message =  'Error making review.';
            return false;
        }
    }

    public function update()
    {
        $validated = $this->validate([
            'description' => ['required', 'string'],
            'title' => ['required', 'string', 'max:200'],
            'room' => ['required', Rule::in(Booking::where('user_id', auth()->user()->id)
            ->where('booked_status', 'checked-in')->pluck('room_id'))]
        ]);
        
        $review = $this->review->update($validated + [
            'user_id' => auth()->user()->id,
            'room_id' => $validated['room'],

        ]);

        if($review){
            $this->reset();
            return true;
        } else {
            $this->message =  'Error updating review.';
            return false;
        }
    }


    public function setReview(Review $review)
    {
        $this->review = $review;
        $this->title = $review->title;
        $this->description = $review->description;
        $this->room = $review->room_id;
    }
}
