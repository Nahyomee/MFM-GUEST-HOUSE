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


            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                  <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                  <label class="form-check-label text-dark" for="flexCheckChecked">
                    Remember this Device
                  </label>
                </div>
                @if (Route::has('password.request'))

                <a class="text-primary fw-medium" href="{{route('password.request')}}">Forgot
                  Password ?</a>
              </div>
              @endif
              <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Sign In</button>
              <div class="d-flex align-items-center justify-content-center">
                <p class="fs-4 mb-0 fw-medium">Don't have an account?</p>
                <a class="text-primary fw-medium ms-2" href="{{route('register')}}">Create an
                  account</a>
              </div>
        </form>
