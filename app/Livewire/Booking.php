<?php

namespace App\Livewire;

use App\Jobs\ReservedJob;
use App\Models\Booking as ModelsBooking;
use App\Models\Room;
use App\Models\User;
use App\Service\PaymentService;
use Closure;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class Booking extends Component
{

    public ?Room $room = null ;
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
    public $type;

    public function mount(Request $request)
    {
        $this->check_in = $request->check_in;
        $this->check_out = $request->check_out;
        $this->no_of_guests = $request->no_of_guests;
        $this->amount_paid = $request->amount_paid;
        $this->type = $request->type;
        $this->gender = $request->gender;
        $this->room = Room::find($request->room_id);
        if(Auth::user()){
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
            $this->phone = Auth::user()->phone;
            $this->country = Auth::user()->country;
            $this->dob = Auth::user()->dob;
        }
    }
    public function render()
    {
        return view('livewire.booking');
    }

    public function save()
    {
       
        $validated= $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required','string', 'email', 'lowercase',
            function (string $attribute, mixed $value, Closure $fail) {
                if(User::where('email', $value)->first() && !Auth::user()){
                    $fail('This email already exists, please sign in and book.');
                }
            }],
            'phone' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date'],
            'id_type' => ['required', 'string', 'max:255'],
            'id_no' => ['required', 'string', 'max:255']
            ]);
        if(Auth::user()){
            $user = User::find(Auth::user()->id);
            $user->update($validated);
        }else{
            $user = User::create($validated + ['password' => 'Password1!#']);
            $user->assignRole('guest'); //assign role
            event(new Registered($user)); 
        }

        $paymentService = new PaymentService();

        $discount = $this->room->type->activeDiscounts()->first();
        if($discount){
            $this->discount = json_encode(['name' => $discount->name, 'percentage' => $discount->percentage]);
        }else{
            $this->discount = '0';
        }
        //encrypt id_type
        $validated['id_no'] = Crypt::encrypt($validated['id_no']);
        
        $txref = $paymentService->generateFlutterwaveReference();
        //create booking
        $booking = ModelsBooking::create($validated + $this->all() +
        ['room_id' => $this->room->id, 'user_id' => $user->id, 'status' => 'reserved', 'txref' => $txref]);
        if($booking){
            if($this->type == 'reservation'){
                $booking->txref = '';
                $booking->save();
                ReservedJob::dispatch($booking);
                if(auth()->user()){
                    sweetalert()->timer(30000)->success('Room reserved.');
                }else{
                    sweetalert()->timer(30000)->success('Room reserved. You can view your dashboard using your email
                    and password: Password1!#');
                }
                return redirect(route('dashboard'));

              
            }else{

                //make payment
                $payload = [
                    'price' => $this->amount_paid,
                    'email' => $validated['email'],
                    'name' => $validated['name'],
                    'description' =>'Payment for booking of '.$this->room->name,
                    'redirect_url' => route('booking.payment', ['booking' => $booking, 'redirect' => Crypt::encrypt(route('dashboard'))])
                ];
                try {
                    $paymentLink =  $paymentService->initialize($payload, $txref);
                    return redirect($paymentLink);
                } catch (\Throwable $th) {
                    //if fail, room will be reserved. Admin can make payment in the reservation side.
                    $booking->txref = '';
                    $booking->save();
                    ReservedJob::dispatch($booking);
                    if(auth()->user()){
                        sweetalert()->timer(30000)->warning('Error making payment. Room reserved instead.
                        You can make payment from your dashboard.');

                    }
                    else{
                        sweetalert()->timer(30000)->warning('Error making payment. Room reserved instead.
                        You can make payment on your dashboard by logging in with your email and password: Password1!#');

                    }
                }
            }
            
        }else{
            //delete user if new user
            if(!Auth::user()){
                $user->removeRole('guest');
                $user->delete();

            }
            sweetalert()->error('Error in processing request. Try again later'); 
        }
    }
}


