<?php

use App\Http\Controllers\PaymentController;
use App\Livewire\Admin\Finance;
use App\Livewire\Admin\FrontDesk;
use App\Livewire\Admin\Guests;
use App\Livewire\Admin\HouseKeeping;
use App\Livewire\Admin\Maintenance;
use App\Livewire\Admin\MartItem;
use App\Livewire\Admin\Room;
use App\Livewire\Admin\RoomType;
use App\Livewire\Admin\Staff;
use App\Livewire\Guest\MiniMart;
use App\Livewire\Guest\Orders;
use App\Livewire\Guest\Rooms;
use App\Livewire\Guest\Transactions;
use App\Livewire\Admin\Orders as LivewireOrders;
use App\Livewire\Admin\Requests;
use App\Livewire\Admin\Reviews;
use App\Livewire\Admin\Services;
use App\Livewire\Admin\Transactions as LivewireTransactions;
use App\Livewire\Booking as LivewireBooking;
use App\Livewire\Guest\Request;
use App\Livewire\Guest\Review;
use App\Livewire\Guest\Services as GuestServices;
use App\Models\Booking;
use App\Models\Review as ModelsReview;
use App\Models\Room as ModelsRoom;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    $rooms = ModelsRoom::inRandomOrder()->limit(4)->get();
    //get 4 random reviews
    $reviews = ModelsReview::inRandomOrder()->limit(4)->get();
    return view('index', compact('rooms', 'reviews'));
})->name('index');
Route::get('/about-us', function(){
    $reviews = ModelsReview::inRandomOrder()->limit(4)->get();
    return view('about', compact('reviews'));
})->name('about');
Route::get('/rooms', function(){
    $reviews = ModelsReview::inRandomOrder()->limit(4)->get();
    return view('rooms', compact( 'reviews'));
})->name('rooms');
Route::view('/gallery', 'gallery')->name('gallery');
Route::view('/contact', 'contact')->name('contact');
Route::get('room/{room}', function(ModelsRoom $room){
    return view('room', compact('room'));
})->name('room');
Route::view('booking', 'booking')->name('booking')->middleware(['auth', 'verified', 'role:guest']);

Route::view('guest/dashboard', 'guest.dashboard')->middleware(['auth', 'customer', 'verified', 'role:guest'])
->name('dashboard');
Route::middleware(['auth', 'customer', 'verified', 'role:guest'])
->prefix('guest')->name('guest.')->group(function(){
    Route::get('bookings', Rooms::class)->name('bookings');
    Route::get('mini-mart', MiniMart::class)->name('mini-mart');
    Route::get('orders', Orders::class)->name('orders');
    Route::get('transactions', Transactions::class)->name('transactions');
    Route::get('services', GuestServices::class)->name('services');
    Route::get('requests', Request::class)->name('requests');
    Route::get('reviews', Review::class)->name('reviews');



});



Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('booking-payment/{booking}/{redirect}', [PaymentController::class, 'saveBookingPayment'])->name('booking.payment');
    Route::get('order-payment/{order}/{redirect}', [PaymentController::class, 'saveOrderPayment'])->name('order.payment');
    Route::get('service-payment/{service}/{redirect}', [PaymentController::class, 'saveServicePayment'])->name('service.payment');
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
    Route::get('orders', LivewireOrders::class)->name('orders');
    Route::get('finance', Finance::class)->name('finance');
    Route::get('transactions', LivewireTransactions::class)->name('transactions');
    Route::get('services', Services::class)->name('services');
    Route::get('requests', Requests::class)->name('requests');
    Route::get('reviews', Reviews::class)->name('reviews');
    Route::get('maintenance', Maintenance::class)->name('maintenance');

});

Route::get('preview-mail', function(){
    
    $booking = Booking::factory()->for(factory: User::find(1))->make(['room_id' => 1]);

    return new \App\Mail\ReservedMail($booking);
})->name('preview-mail');


