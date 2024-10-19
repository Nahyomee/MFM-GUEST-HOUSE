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
        $this->booking = Booking::where('user_id', auth()->user()->id)
            ->where('status', 'booked')->whereIn('booked_status', ['checked-in', 'pending'])
            ->orderBy('check_in')->first();
        $today = Carbon::today();
        $this->checkIn = $today->diffInDays(Carbon::parse($this->booking->check_in));
        $this->checkOut = $today->diffInDays(Carbon::parse($this->booking->check_out));
        return view('livewire.guest.dashboard.statistics');
    }
}
