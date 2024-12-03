<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.auth')] class extends Component
{
    #[Title('Verify Email')]

    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
    <div class="alert alert-success alert-dismissible bg-success text-success border-0 fade show" role="alert">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        A new verification link has been sent to the email address you provided during registration.
      </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <button type="submit" wire:click="sendVerification"
            class="btn btn-primary w-100 py-8 mb-4 rounded-2">Resend Verification Email
        </button>


        <button wire:click="logout" type="submit" class="btn btn-secondary w-100 py-8 mb-4 rounded-2">
            {{ __('Log Out') }}
        </button>
    </div>
</div>

