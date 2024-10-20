<?php

namespace App\Livewire\Guest;

use App\Livewire\Forms\Guest\ReviewForm;
use App\Models\Booking;
use App\Models\Review as ModelsReview;
use Livewire\Component;

use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
class Review extends Component
{
    public ReviewForm $form;

    public ?ModelsReview $review = null;

    #[Layout('layouts.app')]
    #[Title('Reviews')]
    public function render()
    {
        $rooms = Booking::where('user_id', auth()->user()->id)
        ->where('booked_status', 'checked-in')->get();
        return view('livewire.guest.review', compact('rooms'));
    }

    #[On('edit-review')]
    public function setReview($id)
    {
        $review = ModelsReview::findOrFail($id);
        $this->review = $review;
        $this->form->setReview($review);
        $this->dispatch('openReviewModal');
    }

    public function updateReview()
    {
        $this->authorize('update', $this->review);
        if($this->form->update()){
            flash()->success('Review updated.');
            $this->dispatch('refreshDatatable');
            $this->dispatch('closeReviewModal');


        }else{
            flash()->error($this->form->message);
            $this->reset();

        }
    }


    public function deleteReview(ModelsReview $review)
    {
        $this->authorize('delete', $review);
        if($review->delete()){
                flash()->success('Review deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Review not deleted');
        } 
        
        
    } 
}

