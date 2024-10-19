<?php

namespace App\Livewire\Forms;

use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ServiceForm extends Form
{
    public ?Service $service = null;
    public $name = '';
    public $price = 100;


    public function store()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:services'],
            'price' => ['required', 'numeric', 'min:100']
        ]);

        
        $service = Service::create($validated);
        if($service){
            $this->reset();
            return true;
        }
        return false;
    }


    public function update()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('services')->ignore($this->service->id)],
            'price' => ['required', 'numeric', 'min:100']

        ]);

        $service = $this->service->update($validated);
        if($service){
            return true;
        }
        return false;
    }


    public function setService(Service $service)
    {
        $this->service = $service;
        $this->name = $service->name;
        $this->price = $service->price;
    }
}
