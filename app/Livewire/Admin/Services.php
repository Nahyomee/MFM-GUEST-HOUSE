<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\ServiceForm;
use App\Models\Service;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;

class Services extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title(content: 'Services')]

    public ServiceForm $form;

    public ?Service $service;

    public function addService()
    {
        $this->authorize('create', Service::class);
        if($this->form->store()){
            $this->dispatch('closeAddServiceModal');
            $this->dispatch('refreshDatatable');
            
            flash()->success('Service created.');

        }
        else{
           flash()->error('Error creating service.');
        }
    }

    public function deleteService(Service $service)
    {

        $this->authorize('delete', $service);
       
        if($service->delete()){
                flash()->success('Service deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Service not deleted');
        } 
        
        
    } 

    #[On(event: 'edit-service')]
    public function setEditModal($id)
    {
        $this->service = Service::findOrFail($id);
        $this->form->setService($this->service);
        $this->dispatch('openEditServiceModal');
    }

    public function updateService()
    {
        $this->authorize('update', $this->service);
        if($this->form->update()){
            flash()->success('Service updated.');
            $this->form->reset('name');
            $this->dispatch('closeEditServiceModal');
            $this->dispatch('refreshDatatable');
        }else{
           flash()->error('Error updating service.');
        }
        
    }
}
