<?php

use App\Jobs\BookingReminderJob;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('queue:work --stop-when-empty')->everyFifteenMinutes();
Schedule::command('queue:retry all')->everyFifteenMinutes()->runInBackground();

Schedule::call(function(){
    //check if a room that has been booked has not been checked out
    $today = Carbon::today()->toDateString();
    Booking::where('check_out', '<', $today)->where('booked_status', 'pending')->update(['booked_status' => 'cancelled']);
    Booking::where('check_out', '<', $today)->where('booked_status', 'checked-in')->update(['booked_status' => 'checked-out', 'checked_out_date' => Carbon::today()->toDateTimeString()]);
   
})->hourly();

Schedule::call(function(){
     //send reminder for a booking 3 days before hand
     $targetDate = Carbon::today()->addDays(3);

     $bookings = Booking::whereDate('check_in', $targetDate)->get();
     foreach ($bookings as $value) {
         BookingReminderJob::dispatch($value);
     }
})->hourly();

if(app()->environment('local')){
    Schedule::call(function(){
        //log
        Log::info('Running hourly job');
    })->everyFifteenMinutes();
}