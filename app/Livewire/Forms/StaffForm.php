<?php

namespace App\Livewire\Forms;

use App\Models\Staff;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class StaffForm extends Form
{
    
    public string $name = '';
    public string $role = '';
    public string $phone = '';
    public string $address = '';

    public ?Staff $staff;
    
    
    public function store()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        
        $staff = Staff::create($validated);
        if($staff){
            $this->reset();
            return true;
        }
        return false;
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $staff = $this->staff->update($validated);
        if($staff){
            return true;
        }
        return false;
    }
    public function setStaff(Staff $staff)
    {
        $this->staff = $staff;
        $this->name = $staff->name;
        $this->role = $staff->role;
        $this->address = $staff->address;
        $this->phone = $staff->phone;
    }
}
