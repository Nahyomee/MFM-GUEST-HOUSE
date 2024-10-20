<?php

namespace App\Livewire\Guest\Dashboard;

use App\Models\Booking;
use Carbon\Carbon;
use Livewire\Component;

class Statistics extends Component
{
    public $checkIn = 0;
    public $checkOut = 0;
    public $pendingRequests = 0;

    public $booking = null;

    public function render()
    {
        $booking = Booking::where('user_id', auth()->user()->id)
            ->where('status', 'booked')->where('booked_status',  'pending')
            ->orderBy('check_in')->first();
        $today = Carbon::today();
        $this->checkIn = $today->diffInDays(Carbon::parse($booking->check_in));        
        $booking = Booking::where('user_id', auth()->user()->id)
        ->where('status', 'booked')->where('booked_status',  'checked-in')
        ->orderBy('check_in')->first();
        $this->checkOut = $today->diffInDays(Carbon::parse($booking->check_out));
        return view('livewire.guest.dashboard.statistics');
    }
}
