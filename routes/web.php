<?php

use App\Http\Controllers\PaymentController;
use App\Livewire\Admin\FrontDesk;
use App\Livewire\Admin\Guests;
use App\Livewire\Admin\HouseKeeping;
use App\Livewire\Admin\MartItem;
use App\Livewire\Admin\Room;
use App\Livewire\Admin\RoomType;
use App\Livewire\Admin\Staff;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'customer', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('booking-payment/{booking}/{redirect}', [PaymentController::class, 'saveBookingPayment'])->name('booking.payment');
});

Route::middleware(['auth', 'admin', 'verified', 'role:admin|front desk'])->name('admin.')
->prefix('admin')->group(function(){
    Route::view('dashboard', 'admin.dashboard') ->name('dashboard');
    Route::view('front-desk', 'admin.front-desk')->name('frontdesk');

    
   Route::get('add-admin', FrontDesk::class)->name('addadmin');
   Route::get('staff', Staff::class)->name('staff');
   Route::get('mini-mart', MartItem::class)->name('mini-mart');
   Route::get('room-types', RoomType::class)->name('room-types');
   Route::get('rooms', Room::class)->name('rooms');
   Route::get('housekeeping', HouseKeeping::class)->name('housekeeping');
   Route::get('guests', Guests::class)->name('guests');

});

Route::get('preview-mail', function(){
    $booking = Booking::factory()->for(factory: User::find(1))->make(['room_id' => 1]);

    return new \App\Mail\ReservedMail($booking);
})->name('preview-mail');


