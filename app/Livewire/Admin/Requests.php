<?php

namespace App\Livewire\Admin;

use App\Models\Request;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Requests extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title(content: 'Requests')]
    public function render()
    {
        return view('livewire.admin.requests');
    }

    public function inProgress($id)
    {
        $order = Request::find($id);
        if($order->order_status != "pending"){
            flash()->error("Request status cannot be changed.");
        }else{
            $order->order_status = "in progress";
            if($order->save()){
                flash()->success("Request changed to in progress");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error changing request status.");
            }
        }
    }

    public function complete($id)
    {
        $order = Request::find($id);
        if($order->order_status != "in progress"){
            flash()->error("Request status cannot be changed.");
        }else{
            $order->order_status = "completed";
            if($order->save()){
                flash()->success("Request changed to completed");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error changing request status.");
            }
        }
    }

    public function cancel($id)
    {
        $order = Request::find($id);
        if($order->order_status == "completed" || $order->order_status == "cancelled"){
            flash()->error("Request status cannot be cancelled.");
        }else{
            $order->order_status = "cancelled";
            if($order->save()){
                flash()->success("Request cancelled");
                $this->dispatch('refreshDatatable');
            }else{
            flash()->error("Error cancelling request.");
            }
        }
    }
}
