<?php

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('queue:work --stop-when-empty')->everyMinute();
Schedule::command('queue:retry all')->everyMinute()->runInBackground();

Schedule::call(function(){
    //check if a room that has been booked has not been checked out
    $today = Carbon::today()->toDateString();
    $bookings = Booking::whereDate('check_out', '<', $today)->where('status', 'pending');
})->everyMinute();