<?php

namespace App\Livewire\Guest;

use App\Livewire\Forms\Guest\OrderForm;
use App\Models\Booking;
use App\Models\MartItem;
use App\Models\Order;
use App\Notifications\OrderMade;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class MiniMart extends Component
{
    #[Layout('layouts.app')]
    #[Title('Mini Mart')]

    public OrderForm $form;
    public MartItem $item;

    public $price = 0;

    public $max = 0;

    public function render()
    {
        $rooms = Booking::where('user_id', auth()->user()->id)
        ->where('booked_status', 'checked-in')->get();
        return view('livewire.guest.mini-mart', compact('rooms'));
    }

    public function buy($id)
    {
        $item = MartItem::find($id);
        $this->item = $item;
        $this->max = $item->quantity;
        $this->form->item = $item;
        $this->price = $this->form->quantity * $this->item->price;
        $this->dispatch('openMartModal');
    }

    public function order()
    {
        $this->authorize('create', Order::class);
        if($this->form->store()){
            $order = [
                'type' => 'Order',
                'notification' => 'New order has been made.',
                'url' => route('admin.orders')
            ];
            Notification::send(auth()->user(), new OrderMade($order));
            flash()->success('Order made.');
        }else{
            flash()->error($this->form->message);
            $this->reset();
            $this->dispatch('closeMartModal');

        }
    }

    public function updatedFormQuantity($value, $property)
    {
        if($property == 'quantity'){
            $this->price = $value * $this->item->price;
        }
    }

}
