<?php

namespace App\Livewire\Forms\Guest;

use App\Jobs\ReservedJob;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Notifications\BookingNotification;
use App\Service\PaymentService;
use Closure;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class BookingForm extends Form
{
    public ?Booking $booking;
    public $room = '';
    public string $country = 'Nigeria';
    public string $id_type = '';
    public string $id_no = '';
    public  $check_in = '';
    public  $check_out = '';
    public  $no_of_guests = 1;
    public  $discount = 0;
    public  $amount_paid = 0;
    public $message = '';
    
    public $mode = "";

    public function store()
    {
        $paymentService = new PaymentService();
        $validated= $this->validate([
            'room' => ['required', 
                        Rule::in(Room::all()->pluck('id')->toArray()),
                        function (string $attribute, mixed $value, Closure $fail) {
                            //check if no of guests is > room capacity
                            $room = Room::find($value);
                            if (strtolower($room->type->name) != 'hostel' && !$room->isAvailable($this->check_in, $this->check_out) ) {
                                $fail("Room is not available between the dates {$this->check_in} & {$this->check_out}");
                            }
                            if (strtolower($room->type->name) == 'hostel' && $room->gender != auth()->user()->gender ) {
                                $fail("You're not eligible to use this room. Gender does not match.");
                            }
                        }
                    ],
            'id_type' => ['required', 'string', 'max:255'],
            'id_no' => ['required', 'string', 'max:255'],
            'check_in' => ['required', 'date','after_or_equal:today'],
            'check_out' => ['required', 'date','after_or_equal:check_in'],
            'no_of_guests' => ['required', 'integer',
                    function (string $attribute, mixed $value, Closure $fail) {
                        //check if no of guests is > room capacity
                        $room = Room::find($this->room);
                        //dd($room);
                        if ($room && $value > $room->capacity ) {
                            $fail("The no of guests is greater than room capacity.");
                        }
                        //check for hostel type if no is > remaining rooms
                        if($room  && strtolower($room->type->name) == 'hostel') {
                            //check bookings for the dates
                            $bookings = $room->getBookings($this->check_in, $this->check_out);
                            if($bookings->count() > 0) { 
                                //if there are bookings get the sum of the no of guests 
                                //and check if the total number of guests will be > the capacity
                                if($bookings->sum('no_of_guests') + $value > $room->capacity ) {
                                    $fail("Space for only ".$room->capacity - $bookings->sum('no_of_guests')." guest(s) is available.");
                                }

                            }
                        }
                    }
            ],
             
        ]);

        //save booking
        $validated['amount_paid'] = $this->amount_paid;
        //get discount
        $room = Room::find($this->room);
        $discount = $room->type->activeDiscounts()->first();
        if($discount){
            // $validated['amount_paid'] = $total -  ($total *  $discount->percentage/100);
            $validated['discount'] = json_encode(['name' => $discount->name, 'percentage' => $discount->percentage]);
        }else{
            $validated['discount'] = '0';
            //  $validated['amount_paid'] = $total;
        }
        //encrypt id_type
        $validated['id_no'] = Crypt::encrypt($validated['id_no']);
        
        $txref = $paymentService->generateFlutterwaveReference();
        $booking = Booking::create($validated + 
            ['room_id' => $room->id, 'user_id' => auth()->user()->id, 
            'status' => 'reserved', 'txref' => $txref]    
        );
        if($booking){
            if($this->mode == 'Reserve'){
                $booking->txref = '';
                $booking->save();
                ReservedJob::dispatch($booking);
                $notif = [
                    'notification' => 'Room has been reserved.',
                    'url' => route('admin.frontdesk')
                ];
                Notification::send(User::role(['admin', 'front desk'])->get(), new BookingNotification($notif));
                $this->reset();
                $this->message = 'Room reserved.';
                return true;
            }
            
            //make payment
            $payload = [
                'price' => $validated['amount_paid'],
                'email' => auth()->user()->email,
                'name' => auth()->user()->name,
                'description' =>'Payment for booking of '.$room->name,
                'redirect_url' => route('booking.payment', ['booking' => $booking, 'redirect' => Crypt::encrypt(route('dashboard'))])
            ];
            try {
                $paymentLink =  $paymentService->initialize($payload, $txref);
                $this->reset();
                return redirect($paymentLink);
            } catch (\Throwable $th) {
                //if fail, room will be reserved. Admin can make payment in the reservation side.
                $booking->txref = '';
                $booking->save();
                ReservedJob::dispatch($booking);
                $this->message = 'Error making payment. Room reserved instead.';
                return false;
            }

        }else{
            return false;
        }

    }

    public function update()
    {
        $validated= $this->validate([
            'room' => ['required', 
                        Rule::in(Room::all()->pluck('id')->toArray()),
                        function (string $attribute, mixed $value, Closure $fail) {
                            //check if no of guests is > room capacity
                            $room = Room::find($value);
                            if (strtolower($room->type->name) != 'hostel' && !$room->isAvailable($this->check_in, $this->check_out, $this->booking->user_id) ) {
                                $fail("Room is not available between the dates {$this->check_in} & {$this->check_out}");
                            }
                            if (strtolower($room->type->name) == 'hostel' && $room->gender != auth()->user()->gender ) {
                                $fail("You're not eligible to use this room. Gender does not match.");
                            }
                        }
                    ],
            'country' => ['required', 'string', 'max:255'],
            'id_type' => ['required', 'string', 'max:255'],
            'id_no' => ['required', 'string', 'max:255'],
            'check_in' => ['required', 'date','after_or_equal:today'],
            'check_out' => ['required', 'date','after_or_equal:check_in'],
            'no_of_guests' => ['required', 'integer',
                    function (string $attribute, mixed $value, Closure $fail) {
                        //check if no of guests is > room capacity
                        $room = Room::find($this->room);
                        //dd($room);
                        if ($room && $value > $room->capacity ) {
                            $fail("The no of guests is greater than room capacity.");
                        }
                        //check for hostel type if no is > remaining rooms
                        if($room  && strtolower($room->type->name) == 'hostel') {
                            //check bookings for the dates
                            $bookings = $room->getBookings($this->check_in, $this->check_out);
                            if($bookings->count() > 0) { 
                                //if there are bookings get the sum of the no of guests 
                                //and check if the total number of guests will be > the capacity
                                $sum = $bookings->sum('no_of_guests') - $this->booking->no_of_guests;
                                if($sum + $value > $room->capacity ) {
                                    $fail("Space for only ".$room->capacity - $sum ." guest(s) is available.");
                                }

                            }
                        }
                    }
            ],
             
        ]);
        
        //update booking
        $room = Room::find($this->room);
        $discount = $room->type->activeDiscounts()->first();
        if($discount){
            $validated['discount'] = json_encode(['name' => $discount->name, 'percentage' => $discount->percentage]);
        }else{
            $validated['discount'] = '0';
        }
        $validated['id_no'] = Crypt::encrypt($validated['id_no']);
        $validated['amount_paid'] = $this->amount_paid;

        $booking = $this->booking->update($validated);
        if($booking){
            $this->reset();
            return true;
        }else{
            return false;
        }
    }

    public function setBooking(Booking $booking){
        $this->booking = $booking;
        $this->room = $booking->room_id;
        $this->country = $booking->user->country;
        $this->id_no = Crypt::decrypt($booking->id_no);
        $this->id_type = $booking->id_type;
        $this->check_in = $booking->check_in;
        $this->check_out = $booking->check_out;
        $this->no_of_guests = $booking->no_of_guests;
        $this->amount_paid = $booking->amount_paid;
        $this->discount = $booking->discount !=0 ? json_decode($booking->discount)->percentage : 0;
    }
}
