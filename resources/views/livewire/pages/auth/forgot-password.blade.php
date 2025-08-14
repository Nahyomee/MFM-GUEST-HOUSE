<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.auth')] class extends Component
{
    #[Title('Forgot Password')]
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    @if (session('status'))
    <div class="alert alert-success alert-dismissible bg-success text-success border-0 fade show" role="alert">
       {{session('status')}}
      </div>
    @endif
    <form wire:submit="sendPasswordResetLink">
        <!-- Email Address -->
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email</label>
            <input wire:model="email" id="email" class="form-control" type="email" name="email" required autocomplete="username" />
            @error('email')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">{{ __('Email Password Reset Link') }}</button>
            <div class="d-flex align-items-center justify-content-center">
                <p class="fs-2 mb-0 fw-medium">Remembered your password?</p>
                <a class="text-primary fw-medium ms-2" href="{{route('login')}}">Login</a>
              </div>
                
        </div>
    </form>
</div>
