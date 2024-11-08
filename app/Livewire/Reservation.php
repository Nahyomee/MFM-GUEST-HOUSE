<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Reservation extends Component
{
    public Room $room;

    
    public  $check_in =  '';
    public  $check_out = '';
    public  $no_of_guests = 1;
    public  $discount = 0;
    public  $amount_paid = 0;
    public $duration = 0;
    public $gender = 'female';
    public $type = '';

    public function mount(Room $room)
    {
        $this->room = $room;
        $this->check_in = date('Y-m-d');
        $this->check_out = date('Y-m-d', strtotime('tomorrow'));
        $discount = $room->type->activeDiscounts;
        if($discount->count() > 0){
            $this->discount = $discount->first()->percentage;
        }
        $this->gender = auth()->user() ? auth()->user()->gender : 'female';
        $this->loadDetails();
        
    }

    public function render()
    {
        return view('livewire.reservation');
    }

    protected function loadDetails()
    {
        $this->duration = $this->calculateDiff($this->check_in, $this->check_out);
        if($this->discount > 0){
            if(strtolower($this->room->type->name) == 'hostel'){
                $total =$this->room->price * $this->duration * $this->no_of_guests;
                $this->amount_paid = $total -  ($total *  $this->discount/100);
            }else{
                $total =$this->room->price * $this->duration;
                $this->amount_paid = $total -  ($total *  $this->discount/100);
            }
        }else{
            if(strtolower($this->room->type->name) == 'hostel'){
                $this->amount_paid =$this->room->price * $this->duration * $this->no_of_guests;
            }else{
                $this->amount_paid =$this->room->price * $this->duration;
            }

        }
    }

    private function calculateDiff($date1, $date2){
        $date1 = Carbon::parse($date1);
        $date2 = Carbon::parse($date2);
        return $date1->diffInDays($date2);
    }

    public function setBooking()
    {
        $this->type = 'booking';
    }

    public function setReservation()
    {
        $this->type = 'reservation';
    }

    public function savebooking()
    {

        $validated= $this->validate([
            'check_in' => ['required', 'date','after_or_equal:today',
            function (string $attribute, mixed $value, Closure $fail) {
                    if (strtolower($this->room->type->name) != 'hostel' && !$this->room->isAvailable($this->check_in, $this->check_out) ) {
                        $fail("Room is not available between the dates {$this->check_in} & {$this->check_out}");
                    }
                }
            ],
            'check_out' => ['required', 'date','after_or_equal:check_in'],
            'gender' => ['required', 'string', 'in:female,male', 
                function (string $attribute, mixed $value, Closure $fail) {
                    //check if gender is same
                    if (strtolower($this->room->type->name) == 'hostel' && $this->room->gender != $this->gender ) {
                        $fail("You're not eligible to use this room. Gender does not match.");
                    }
                }
            ],
            'no_of_guests' => ['required', 'integer',
                    function (string $attribute, mixed $value, Closure $fail) {
                        //check if no of guests is > room capacity
                        //dd($room);
                        if ($this->room && $value > $this->room->capacity ) {
                            $fail("The no of guests is greater than room capacity.");
                        }
                        //check for hostel type if no is > remaining rooms
                        if($this->room  && strtolower($this->room->type->name) == 'hostel') {
                            //check bookings for the dates
                            $bookings = $this->room->getBookings($this->check_in, $this->check_out);
                            if($bookings->count() > 0) { 
                                //if there are bookings get the sum of the no of guests 
                                //and check if the total number of guests will be > the capacity
                                if($bookings->sum('no_of_guests') + $value > $this->room->capacity ) {
                                    $fail("Space for only ".$this->room->capacity - $bookings->sum('no_of_guests')." guest(s) is available.");
                                }

                            }
                        }
                    }
            ],
             
        ]);

        $booking_data = $this->all();
        unset($booking_data['room']);
        $booking_data['room_id'] = $this->room->id;
        $query = http_build_query($booking_data);
        return redirect(route('booking', $query));
    }
    
    public function updatedCheckIn($property, $value)
    {
        $check_out =  $this->check_out;
        $check_in = ($property === 'check_in') ? $value : $this->check_in;
        if($check_out && $check_in){
            $days = $this->calculateDiff($check_in, $check_out);
           // dd($days);
            if($days > 0){
                $this->duration = $days;
                if($this->discount > 0){
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $total =$this->room->price * $days * $this->no_of_guests;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }else{
                        $total =$this->room->price * $days;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }
                }else{
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $this->amount_paid =$this->room->price * $days * $this->no_of_guests;
                    }else{
                        $this->amount_paid =$this->room->price * $days;
                    }
    
                }
            }else{
                $this->duration = 0;
                $this->amount_paid = 0;
            }
        }
    }
    public function updatedCheckOut($property, $value)
    {
        $check_in =  $this->check_in;
        $check_out = ($property === 'check_out') ? $value : $this->check_out;
        if($check_out && $check_in){
            $days = $this->calculateDiff($check_in, $check_out);
           // dd($days);
            if($days > 0){
                $this->duration = $days;
                if($this->discount > 0){
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $total =$this->room->price * $days * $this->no_of_guests;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }else{
                        $total =$this->room->price * $days;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }
                }else{
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $this->amount_paid =$this->room->price * $days * $this->no_of_guests;
                    }else{
                        $this->amount_paid =$this->room->price * $days;
                    }
    
                }
            }else{
                $this->duration = 0;
                $this->amount_paid = 0;

            }
        }
    }

    public function updatedNoOfGuests($property, $value)
    {
        $check_in =  $this->check_in;
        $check_out = $this->check_out;
        if($check_out && $check_in){
            $days = $this->calculateDiff($check_in, $check_out);
           // dd($days);
            if($days > 0){
                $this->duration = $days;
                $no_of_guests = ($property === 'no_of_guests') ? $value : $this->no_of_guests;
                if($this->discount > 0){
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $total =$this->room->price * $days * $no_of_guests;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }else{
                        $total =$this->room->price * $days;
                        $this->amount_paid = $total -  ($total *  $this->discount/100);
                    }
                }else{
                    if(strtolower($this->room->type->name) == 'hostel'){
                        $this->amount_paid =$this->room->price * $days * $no_of_guests;
                    }else{
                        $this->amount_paid =$this->room->price * $days;
                    }
    
                }
            }else{
                $this->duration = 0;
                $this->amount_paid = 0;

            }
        }
    }
}
