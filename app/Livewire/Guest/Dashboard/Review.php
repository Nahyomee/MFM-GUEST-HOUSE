<?php

namespace App\Livewire\Guest\Dashboard;

use App\Livewire\Forms\Guest\ReviewForm;
use App\Models\Booking;
use App\Models\Review as ModelsReview;
use App\Notifications\ReviewNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class Review extends Component
{

    public ReviewForm $form;

    public function render()
    {
        $rooms = Booking::where('user_id', auth()->user()->id)
            ->where('booked_status', 'checked-in')->get();
        return view('livewire.guest.dashboard.review', compact('rooms'));
    }

    public function submitReview()
    {
        $this->authorize('create', ModelsReview::class);
        if($this->form->store()){
            Notification::send(auth()->user(), new ReviewNotification());
            flash()->success('Review made.');
        }else{
            flash()->error($this->form->message);
            $this->reset();

        }
    }
}
