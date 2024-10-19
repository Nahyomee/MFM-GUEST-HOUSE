<?php

namespace App\Livewire\Forms\Guest;

use App\Models\Booking;
use App\Models\MartItem;
use App\Models\Order;
use App\Service\PaymentService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class OrderForm extends Form
{
    public ?MartItem $item;

    public $quantity = 1;

    public $room = '';
    public $message = '';



    public function store()
    {
        $validated = $this->validate([
            'quantity' => ['required', 'min:1', 'max:'.$this->item->quantity],
            'room' => ['required', Rule::in(Booking::where('user_id', auth()->user()->id)
            ->where('booked_status', 'checked-in')->pluck('room_id'))]
        ]);
        $paymentService = new PaymentService();

        $txref = $paymentService->generateFlutterwaveReference();

        $order = Order::create($validated + [
            'user_id' => auth()->user()->id,
            'item_id'=> $this->item->id,
            'room_id' => $validated['room'],
            'amount_paid' => $this->item->price * $validated['quantity'],
            'txref' => $txref,
        ]);

        if($order){
             //make payment
             $payload = [
                'price' => $this->item->price * $validated['quantity'],
                'email' => auth()->user()->email,
                'name' => auth()->user()->name,
                'description' =>'Payment for  '.$this->item->name,
                'redirect_url' => route('order.payment', ['order' => $order, 'redirect' => Crypt::encrypt(route('guest.mini-mart'))])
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
        $this->message = 'Error creating order';
        return false;
    }
    
}
