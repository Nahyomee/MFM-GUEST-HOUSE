<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Validate;
use Livewire\Form;

class FrontDeskForm extends Form
{
    public string $name = '';
    public string $email = '';
    public string $gender = '';
    public string $phone = '';
    public string $country= 'Afghanistan';
    public string $password = '';
    public string $password_confirmation = '';

    public ?User $user; 
    
    public function store()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'gender' => ['required', 'string', 'in:female,male'],
            'phone' => ['required', 'string', 'max:15'],
            'country' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        
        $validated['password'] = Hash::make($validated['password']);
        
        $user = User::create($validated);
        if($user){
            $user->assignRole('front desk');
            $this->reset();
    
    
            event(new Registered($user));
            return true;
        }
        return false;

    }

    public function update()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'gender' => ['required', 'string', 'in:female,male'],
            'phone' => ['required', 'string', 'max:15'],
            'country' => ['required', 'string'],
            'password' => ['nullable', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = $this->user->update($this->except('password'));
        if($user){
            if($this->password != ''){
                $this->user->password = Hash::make($validated['password']);
                $this->user->save();
            }
            return true;
        }
        return false;
    }

    public function setUser(User $user)
    {
        $this->user = $user;
        $this->name  = $user->name;
        $this->email  = $user->email;
        $this->gender  = $user->gender;
        $this->phone  = $user->phone;
        $this->country  = $user->country;
    }

    
}
