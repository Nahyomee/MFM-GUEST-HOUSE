<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\Attributes\Title;


new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $gender = 'female';
    public string $phone = '';
    public string $country= 'Afghanistan';
    public string $password = '';
    public string $password_confirmation = '';
    
    #[Title('Register')]

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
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

        $user = $user = User::create($validated);
        $user->assignRole('guest');

        Auth::login($user);
        event(new Registered($user));

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

      <div class="col-xl-5 col-xxl-4">
        <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
          <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
            <h2 class="mb-1 fs-7 fw-bolder">Welcome to {{config('app.name')}}</h2>
            <p class="mb-7">Your Dashboard</p>
            
            <form wire:submit="register">
                <!-- Name -->
                <div>
                    <label for="exampleInputEmail1" class="form-label">Name</label>
                    <input wire:model="name" id="name" class="form-control" type="text" name="name" required autofocus autocomplete="name" />
                    @error('name')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input wire:model="email" id="email" class="form-control" type="email" name="email" required autocomplete="username" />
                    @error('email')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <!-- Gender -->
                <div  class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Gender</label>
                    <select wire:model="gender" id="gender" class="form-control" type="text" name="gender">
                        <option value="female">Female</option>
                        <option value="male">Male</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Phone Number</label>
                    <input wire:model="phone" id="phone" class="form-control" type="text" name="phone" required autocomplete="phone" />
                    @error('phone')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            
                <!-- Country -->
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Country</label>
                    <select wire:model="country" id="country" class="form-control" type="text" name="country">
                    @foreach (config('countries') as $countries)
                            <option value="{{$countries}}">{{$countries}}</option>
                        @endforeach
                    </select>
                    @error('country')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Password</label>

                    <input wire:model="password" id="password" class="form-control"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" />

                    @error('password')
                        <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Confirm Password</label>

                    <input wire:model="password_confirmation" id="password_confirmation" class="form-control"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" />

                                    @error('password_confirmation')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Register</button>
                <div class="d-flex align-items-center">
                    <p class="fs-4 mb-0 text-dark">Already have an Account?</p>
                    <a class="text-primary fw-medium ms-2" href="{{ route('login') }}" wire:navigate>Sign In</a>
                </div>
            </form>
          </div>
        </div>
    </div>
