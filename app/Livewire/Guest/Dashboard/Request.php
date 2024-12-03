<?php

namespace App\Livewire\Guest\Dashboard;

use App\Livewire\Forms\Guest\ServiceForm;
use App\Models\Booking;
use App\Models\Request as ModelsRequest;
use App\Models\Service;
use App\Notifications\OrderMade;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\On;
use Livewire\Component;

class Request extends Component
{
    
    public ?Service $service;

    public ServiceForm $form;

    public $price = 0;
    public function render()
    {
        $services = Service::all();
        $rooms = Booking::where('user_id', auth()->user()->id)
        ->where('booked_status', 'checked-in')->get();
        return view('livewire.guest.dashboard.request', compact('services', 'rooms'));
    }

    #[On('request-service')]
    public function setService($id)
    {
        $service = Service::findOrFail($id);
        $this->service = $service;
        $this->form->setService($service);
        $this->price = $service->price;
        $this->dispatch('openServiceModal');
    }

    public function requestService()
    {
        $this->authorize('create', ModelsRequest::class);
        if($this->form->store()){
            flash()->success('Request made.');
            $order = [
                'type' => 'Request',
                'notification' => 'New request has been made.',
                'url' => route('admin.requests')
            ];
            Notification::send(auth()->user(), new OrderMade($order));
            $this->dispatch('refresh-statistics');
        }else{
            flash()->error($this->form->message);
            $this->reset();
            $this->dispatch('closeServiceModal');

        }
    }

    #[On('make-request')]
    public function bookRoom()
    {
        $this->dispatch('openServiceModal');

    }

    public function updatedFormService($value, $property)
    {
        if($property == 'service'){
            $service = Service::findOrFail($value);
            $this->price = $service->price;
        }
    }
}
