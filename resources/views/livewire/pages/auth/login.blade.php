<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.auth')] class extends Component
{

    #[Title('Login')]

    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();
        $user = App\Models\User::find(auth()->user()->id);
        if($user->hasAnyRole('admin', 'front desk')){
            $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: false);

        }
        elseif($user->hasAnyRole('guest')){
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);
        }
    }
}; ?>
<div class="col-xl-5 col-xxl-4">
    <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
      <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
        <h2 class="mb-1 fs-7 fw-bolder">Login</h2>
        
        <form wire:submit="login">
            <!-- Email Address -->
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email</label>
                <input wire:model="form.email" id="email" class="form-control" type="email" name="email" required autocomplete="username" />
                @error('form.email')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Password</label>

                <input wire:model="form.password" id="password" class="form-control"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />

                @error('form.password')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>


            <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Login</button>
            <div class="d-flex align-items-center">
            @if (Route::has('password.request'))

                <p class="fs-4 mb-0 text-dark">Forgot Password?</p>
                <a class="text-primary fw-medium ms-2" href="{{ route('password.request') }}" wire:navigate>Forgot Password</a>
           @endif
           <p class="fs-4 mb-0 text-dark">Don't have an account?</p>
           <a class="text-primary fw-medium ms-2" href="{{ route('register') }}" wire:navigate>Register</a>
            </div>
        </form>
      </div>
    </div>
</div>
