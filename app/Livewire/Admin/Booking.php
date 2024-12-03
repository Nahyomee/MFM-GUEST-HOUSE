<?php

namespace App\Livewire\Admin;

use App\Jobs\CancelReservationJob;
use App\Livewire\Forms\BookingForm;
use App\Models\Booking as ModelsBooking;
use App\Models\Room;
use App\Notifications\BookingNotification;
use App\Service\PaymentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\On;
use Livewire\Component;

class Booking extends Component
{

    public BookingForm $form;

    public ModelsBooking $booking;

    public $mode = "";

    public $title = '';

    public $days = '';
    public function render()
    {
        $rooms = Room::with('type')->get();
        return view('livewire.admin.booking', compact('rooms'));
    }

    public function book()
    {
        $this->authorize('create', ModelsBooking::class);
        if($this->form->store()){
            flash()->success($this->form->message ?? 'Room booked. User can view his dashboard using his email and password: Password1!#');
            $this->dispatch('refreshDatatable');
            $this->dispatch('closeBookModal');

        }else{
            flash()->error($this->form->message ?? 'Error in booking room');
        } 
    }

    public function updateBooking()
    {
        $this->authorize('update', $this->booking);
        if($this->booking->status == 'reserved'){
            if($this->form->update()){
                flash()->success('Reservation updated');
                $this->dispatch('refreshDatatable');
                $this->dispatch('closeEditBookModal');
    
            }else{
                flash()->error($this->form->message ?? 'Error in booking room');
            } 
        }else{
            flash()->error('Cannot edit already booked room.');
        }
    }

    #[On(event: 'cancel-reservation')]
    public function cancelReservation($id)
    {
        $booking = ModelsBooking::find($id);
        if($booking->status == 'reserved'){
            $this->authorize('update', $booking);
            $booking->booked_status = 'cancelled';
            if($booking->save()){
                CancelReservationJob::dispatch($booking);
                $notif = [
                    'notification' => 'Reservation has been cancelled.',
                    'url' => route('guest.rooms')
                ];
                Notification::send($booking->user, new BookingNotification($notif));
                flash()->success('Reservation cancelled');
                $this->dispatch('refreshDatatable');
            }else{
                flash()->error('Error cancelling reservation.');

            }
            
        }else{
            flash()->error('Error cancelling reservation.');
        }
    }

    #[On(event:'pay')]
    public function pay($id)
    {
        $booking = ModelsBooking::find($id);
        if($booking->status == 'reserved'){
            $paymentService =  new PaymentService();
            $txref = $paymentService->generateFlutterwaveReference();
            $booking->txref = $txref;
            $booking->save();
            $payload = [
                'price' => $booking->amount_paid,
                'email' => $booking->user->email,
                'name' => $booking->user->name,
                'description' =>'Payment for booking of '.$booking->room->name,
                'redirect_url' => route('booking.payment', ['booking' => $booking, 'redirect' => Crypt::encrypt(route('admin.dashboard'))])
            ];
            try {
                $paymentLink =  $paymentService->initialize($payload, $txref);
                $this->reset();
                return redirect($paymentLink);
            } catch (\Throwable $th) {
                //if fail, clear txref.
                $booking->txref = '';
                $booking->save();
                flash()->error('Error making payment.');
            }

        }
        else{
            flash()->error('Cannot pay for already booked room.');
        }
    }

    #[On('edit-reservation')]
    public function editBooking($id)
    {
        $booking = ModelsBooking::find($id);
        if($booking->status == 'reserved'){
            $this->booking = $booking;
            $this->form->setBooking($booking);
            $this->dispatch('openEditBookModal');
            
        }
        else{
            flash()->error('Cannot update booking.');
        }

    }

    #[On(event: 'check-in')]
    public function checkIn($id)
    {
        $booking = ModelsBooking::find($id);
        $this->authorize('update', $booking);
        if($booking->status != 'booked' || $booking->booked_status != 'pending') {
            flash()->error('Unable to check in to room');
        }else{
            $booking->booked_status = 'checked-in';
            $booking->checked_in_date = Carbon::now()->toDateTimeString();
            if($booking->save()){
                if(strtolower($booking->room->type->name) === 'hostel'){
                    //if the room type is hostel, check if all capacity has been taken
                    //if they have, change the status of the room to booked
                    $capacity = ModelsBooking::where('room_id', $booking->room_id)->where('booked_status', 'checked-in')->sum('no_of_guests');
                    if($capacity == $booking->room->capacity){
                        $booking->room->status = 'booked';
                        if($booking->room->save()){
                            flash()->success('Guest checked in successfully.');
                            $this->dispatch('refreshDatatable');
                        }else{
                            $booking->booked_status = 'pending';
                            $booking->checked_in_date = '';
                            $booking->save();
                            flash()->error('Error checking in.');
                        }
                    }else{
                        flash()->success('Guest checked in successfully.');
                        $this->dispatch('refreshDatatable');
                    }

                }else{
                    flash()->success('Guest checked in successfully.');
                    $this->dispatch('refreshDatatable');
                }

            }else{
                flash()->error('Error checking in.');
            }

        }
    }

    #[On(event: 'checkout')]
    public function checkOut($id)
    {
        $booking = ModelsBooking::find($id);
        $this->authorize('update', $booking);
        if($booking->status != 'booked' || $booking->booked_status != 'checked-in') {
            flash()->error('Unable to checkout from room');
        }else{
            $booking->booked_status = 'checked-out';
            $booking->checked_out_date = Carbon::now()->toDateTimeString();
            if($booking->save()){
                $booking->room->status = 'available';
                if($booking->room->save()){
                    flash()->success('Guest checked out successfully.');
                    $this->dispatch('refreshDatatable');
                }else{
                    $booking->booked_status = 'checked-in';
                    $booking->checked_out_date = '';
                    $booking->save();
                    flash()->error('Error checking out.');
                }

            }else{
                flash()->error('Error checking out.');
            }

        }
    }

    /* public function updating($property, $value)
    {
        if($property === 'form.room' || $property === 'form.check_in'|| $property === 'form.check_out' )
        
        $check_in = ($property === 'form.check_in') ? $value : $this->form->check_in;
        $check_out = ($property === 'form.check_out') ? $value : $this->form->check_out;
        if($check_out){
            $check_in = Carbon::parse($check_in);
            $check_out = Carbon::parse($check_out);
            $days = $check_in->diffInDays($check_out);
           // dd($days);
            if($days > 0){
                //check if room has been chosen
                $room = ($property === 'form.room') ? $value : $this->form->room;
                if($room){
                    $room = Room::find($room);
                    $discount = $room->type->activeDiscounts;
                    if($discount->count() > 0){
                        $this->form->discount = $discount->first()->percentage;
                        //dd('h');
                        $total =$room->price * $days;
                        $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                    }
                    else{
                        $this->form->discount = 0;
                        $this->form->amount_paid = $room->price * $days;
                    }
                }else{
                    $this->form->discount = 0;
                    $this->form->amount_paid = 0;
                }
            }else{
                $this->form->discount = 0;
                $this->form->amount_paid = 0;

            }
        }else{
            $this->form->discount = 0;
            $this->form->amount_paid = 0;

        }
    } */

    public function updatedFormRoom($property, $value)
    {
        $check_in = $this->form->check_in;
        $check_out = $this->form->check_out;
        if($check_out && $check_in){
            $check_in = Carbon::parse($check_in);
            $check_out = Carbon::parse($check_out);
            $days = $check_in->diffInDays($check_out);
           // dd($days);
            if($days > 0){
                //check if room has been chosen
                $room = ($property === 'form.room') ? $value : $this->form->room;
                if($room){
                    $room = Room::find($room);
                    $discount = $room->type->activeDiscounts;
                    if($discount->count() > 0){
                        $this->form->discount = $discount->first()->percentage;
                        if(strtolower($room->type->name) == 'hostel'){
                            $total =$room->price * $days * $this->form->no_of_guests;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }else{
                            $total =$room->price * $days;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }
                    }
                    else{
                        if(strtolower($room->type->name) == 'hostel'){
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days * $this->form->no_of_guests;
                        }else{
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days;
                        }
                    }
                }else{
                    $this->form->discount = 0;
                    $this->form->amount_paid = 0;
                }
            }else{
                $this->form->discount = 0;
                $this->form->amount_paid = 0;

            }
        }else{
            $this->form->discount = 0;
            $this->form->amount_paid = 0;

        }
    }

    public function updatedFormCheckOut($property, $value)
    {
        $check_in =  $this->form->check_in;
        $check_out = ($property === 'form.check_out') ? $value : $this->form->check_out;
        if($check_out && $check_in){
            $check_in = Carbon::parse($check_in);
            $check_out = Carbon::parse($check_out);
            $days = $check_in->diffInDays($check_out);
           // dd($days);
            if($days > 0){
                $this->days = " ($days nights)";

                //check if room has been chosen
                $room = $this->form->room;
                if($room){
                    $room = Room::find($room);
                    $discount = $room->type->activeDiscounts;
                    if($discount->count() > 0){
                        $this->form->discount = $discount->first()->percentage;
                        if(strtolower($room->type->name) == 'hostel'){
                            $total =$room->price * $days * $this->form->no_of_guests;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }else{
                            $total =$room->price * $days;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }
                    }
                    else{
                        if(strtolower($room->type->name) == 'hostel'){
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days * $this->form->no_of_guests;
                        }else{
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days;
                        }
                    }
                }else{
                    $this->form->discount = 0;
                    $this->form->amount_paid = 0;
                }
            }else{
                $this->form->discount = 0;
                $this->form->amount_paid = 0;

            }
        }else{
            $this->form->discount = 0;
            $this->form->amount_paid = 0;

        }
    }

    public function updatedFormCheckIn($property, $value)
    {
        $check_in = ($property === 'form.check_in') ? $value : $this->form->check_in;
        $check_out = $this->form->check_out;
        if($check_out && $check_in){
            $check_in = Carbon::parse($check_in);
            $check_out = Carbon::parse($check_out);
            $days = $check_in->diffInDays($check_out);
           // dd($days);
            if($days > 0){
                $this->days = " ($days nights)";

                //check if room has been chosen
                $room = $this->form->room;
                if($room){
                    $room = Room::find($room);
                    $discount = $room->type->activeDiscounts;
                    if($discount->count() > 0){
                        $this->form->discount = $discount->first()->percentage;
                        if(strtolower($room->type->name) == 'hostel'){
                            $total =$room->price * $days * $this->form->no_of_guests;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }else{
                            $total =$room->price * $days;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }
                    }
                    else{
                        if(strtolower($room->type->name) == 'hostel'){
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days * $this->form->no_of_guests;
                        }else{
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days;
                        }
                    }
                }else{
                    $this->form->discount = 0;
                    $this->form->amount_paid = 0;
                }
            }else{
                $this->form->discount = 0;
                $this->form->amount_paid = 0;

            }
        }else{
            $this->form->discount = 0;
            $this->form->amount_paid = 0;

        }
    }

    public function updatedFormNoOfGuests($property, $value)
    {
        $check_in =  $this->form->check_in;
        $check_out = $this->form->check_out;
        if($check_out && $check_in){
            $check_in = Carbon::parse($check_in);
            $check_out = Carbon::parse($check_out);
            $days = $check_in->diffInDays($check_out);
           // dd($days);
            if($days > 0){
                //check if room has been chosen
                $room = $this->form->room;
                if($room){
                    $room = Room::find($room);
                    $discount = $room->type->activeDiscounts;
                    $no_of_guests = ($property === 'form.no_of_guests') ? $value : $this->form->no_of_guests;
                    if($discount->count() > 0){
                        $this->form->discount = $discount->first()->percentage;
                        if(strtolower($room->type->name) == 'hostel'){
                            $total =$room->price * $days * $no_of_guests;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }else{
                            $total =$room->price * $days;
                            $this->form->amount_paid = $total -  ($total *  $discount->first()->percentage/100);
                        }
                    }
                    else{
                        if(strtolower($room->type->name) == 'hostel'){
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days * $no_of_guests;
                        }else{
                            $this->form->discount = 0;
                            $this->form->amount_paid = $room->price * $days;
                        }
                    }
                }else{
                    $this->form->discount = 0;
                    $this->form->amount_paid = 0;
                }
            }else{
                $this->form->discount = 0;
                $this->form->amount_paid = 0;

            }
        }else{
            $this->form->discount = 0;
            $this->form->amount_paid = 0;

        }
    }

    #[On('book-room')]
    public function bookRoom()
    {
        if($this->mode !== 'Book'){
            $this->mode = 'Book';
            $this->title = 'Book room';
            $this->form->mode = 'Book';
        }
        $this->dispatch('openBookModal');

    }

    #[On(event: 'reserve-room')]
    public function reserveRoom()
    {
        if($this->mode !== 'Reserve'){
            $this->mode = 'Reserve';
            $this->title = 'Reserve room';
            $this->form->mode = 'Reserve';
        }
        $this->dispatch('openBookModal');

    }

 
}
