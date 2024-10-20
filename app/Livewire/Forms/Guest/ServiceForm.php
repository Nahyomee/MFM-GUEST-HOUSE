<?php

namespace App\Livewire\Forms\Guest;

use App\Models\Booking;
use App\Models\Request;
use App\Models\Service;
use App\Service\PaymentService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ServiceForm extends Form
{

    public $description = '';

    public $service = '';

    public $room = '';
    public $message = '';



    public function store()
    {
        $validated = $this->validate([
            'description' => ['required', 'string'],
            'service' => ['required', Rule::in(Service::all()->pluck('id')->toArray())],
            'room' => ['required', Rule::in(Booking::where('user_id', auth()->user()->id)
            ->where('booked_status', 'checked-in')->pluck('room_id'))]
        ]);
        $paymentService = new PaymentService();

        $txref = $paymentService->generateFlutterwaveReference();

        $service = Service::find($this->service);
        $order = Request::create($validated + [
            'user_id' => auth()->user()->id,
            'service_id'=> $this->service,
            'room_id' => $validated['room'],
            'amount_paid' => $service->price,
            'txref' => $txref,

        ]);

        if($order){
             //make payment
             $payload = [
                'price' => $service->price,
                'email' => auth()->user()->email,
                'name' => auth()->user()->name,
                'description' =>'Payment for  '.$service->name,
                'redirect_url' => route('service.payment', ['service' => $service, 'redirect' => Crypt::encrypt(route('guest.requests'))])
            ];
            try {
                $paymentLink =  $paymentService->initialize($payload, $txref);
                $this->reset();
                return redirect($paymentLink);
            } catch (\Throwable $th) {
                //if fail, room will be reserved. Admin can make payment in the reservation side.
                $order->delete();
                $this->message = $th->getMessage() ?? 'Error making payment.';
                return false;
            }
        }
        $this->message = 'Error creating request';
        return false;
    }

    public function setService(Service $service)
    {
        $this->service = $service->id;
    }
}
