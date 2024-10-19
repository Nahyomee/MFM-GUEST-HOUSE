<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;

class Orders extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title(content: 'Orders')]

    public function render()
    {
        return view('livewire.admin.orders');
    }

    public function inProgress($id)
    {
        $order = Order::find($id);
        if($order->order_status != "pending"){
            flash()->error("Order status cannot be changed.");
        }else{
            $order->order_status = "in progress";
            if($order->save()){
                flash()->success("Order changed to in progress");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error changing order status.");
            }
        }
    }

    public function complete($id)
    {
        $order = Order::find($id);
        if($order->order_status != "in progress"){
            flash()->error("Order status cannot be changed.");
        }else{
            $order->order_status = "completed";
            if($order->save()){
                flash()->success("Order changed to completed");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error changing order status.");
            }
        }
    }

    public function cancel($id)
    {
        $order = Order::find($id);
        if($order->order_status == "completed" || $order->order_status == "cancelled"){
            flash()->error("Order status cannot be cancelled.");
        }else{
            $order->order_status = "cancelled";
            if($order->save()){
                flash()->success("Order cancelled");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error cancelling order.");
            }
        }
    }
}
