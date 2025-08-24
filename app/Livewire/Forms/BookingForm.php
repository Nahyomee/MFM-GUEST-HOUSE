<?php

namespace App\Livewire\Forms;

use App\Jobs\ReservedJob;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Service\BookingService;
use App\Service\PaymentService;
use Closure;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class BookingForm extends Form
{

    public ?Booking $booking;
    public $room = '';
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $country = 'Nigeria';
    public string $gender = '';
    public  $dob = '';
    public string $id_type = '';
    public string $id_no = '';
    public  $check_in = '';
    public  $check_out = '';
    public  $no_of_guests = 1;
    public  $discount = 0;
    public  $amount_paid = 0;
    public $message = '';
    public $payment_method = '';
    
    public $mode = "";

    public function store()
    {
        $paymentService = new PaymentService();
        $bookingService = new BookingService();
        $validated= $this->validate([
            'room' => ['required', 
                        Rule::in(Room::all()->pluck('id')->toArray()),
                        function (string $attribute, mixed $value, Closure $fail) {
                            //check if no of guests is > room capacity
                            $room = Room::find($value);
                            if (strtolower($room->type->name) != 'hostel' && !$room->isAvailable($this->check_in, $this->check_out) ) {
                                $fail("Room is not available between the dates {$this->check_in} & {$this->check_out}");
                            }
                            if (strtolower($room->type->name) == 'hostel' && $room->gender != $this->gender ) {
                                $fail("You're not eligible to use this room. Gender does not match.");
                            }
                        }
                    ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required','string', 'email', 'lowercase', 'unique:users'],
            'phone' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'in:female,male'],
            'payment_method' => ['required', 'string', 'in:pos,bank transfer,cash,flutterwave'],
            'dob' => ['required', 'date'],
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

        
        //store user
        $user = User::create($validated + ['password' => 'Password1!#']);
        if($user){
            $user->assignRole('guest'); //assign role
            event(new Registered($user)); //send verification mail
            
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
            $validated['room_id'] = $room->id;
            $validated['user_id'] = $user->id;

            if($this->mode == 'Reserve'){
                $booking = $bookingService->reserveRoom($validated);
                if($booking){
                    $this->reset();
                    $this->message = 'Room reserved. User can view his dashboard using his email and password: Password1!#';
                    return true;
                }else{
                    $user->removeRole('guest');
                    $user->delete();
                    $this->message = 'Error reserving room. Try again later.';
                    return false;
                }
            }else{
                //check if payment method is flutterwave
                if($this->payment_method == 'flutterwave'){
                    $txref = $paymentService->generateFlutterwaveReference();
                    $validated['txref'] = $txref;
                    $booking = Booking::create($validated + 
                        ['status' => 'reserved']    
                    );
                    if($booking){                        
                        //make payment
                        $payload = [
                            'price' => $validated['amount_paid'],
                            'email' => $validated['email'],
                            'name' => $validated['name'],
                            'description' =>'Payment for booking of '.$room->name,
                            'redirect_url' => route('booking.payment', ['booking' => $booking, 'redirect' => Crypt::encrypt(route('admin.dashboard'))])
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
                        //delete user
                        $user->removeRole('guest');
                        $user->delete();
                        return false;
                    }
                }else{
                    $booking = $bookingService->bookOffline($validated);
                    if($booking){
                        $this->reset();
                        $this->message = 'Room booked. User can view his dashboard using his email and password: Password1!#';
                        return true;
                    }else{
                        $user->removeRole('guest');
                        $user->delete();
                        $this->message = 'Error booking room. Try again later.';
                        return false;
                    }
                }
            }


            

        }else{
            $this->message = 'Error creating user. Try again later.';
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
                            if (strtolower($room->type->name) == 'hostel' && $room->gender != $this->gender ) {
                                $fail("You're not eligible to use this room. Gender does not match.");
                            }
                        }
                    ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required','string', 'email', 'lowercase', Rule::unique('users')->ignore($this->booking->user)],
            'phone' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'in:female,male'],
            'dob' => ['required', 'date'],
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

        //update user
        $user = $this->booking->user;
        $user = $user->update($validated);
        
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

        $booking = $this->booking->update($validated + ['room_id' => $room->id]);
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
        $this->name = $booking->user->name;
        $this->gender = $booking->user->gender;
        $this->email = $booking->user->email;
        $this->phone = $booking->user->phone;
        $this->country = $booking->user->country;
        $this->dob = $booking->user->dob;
        $this->id_no = Crypt::decrypt($booking->id_no);
        $this->id_type = $booking->id_type;
        $this->check_in = $booking->check_in;
        $this->check_out = $booking->check_out;
        $this->no_of_guests = $booking->no_of_guests;
        $this->amount_paid = $booking->amount_paid;
        $this->discount = $booking->discount !=0 ? json_decode($booking->discount)->percentage : 0;
    }

    
}
