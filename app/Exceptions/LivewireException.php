<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Session\TokenMismatchException;
use Livewire\Exceptions\MethodNotFoundException;
use Livewire\Exceptions\PublicPropertyNotFoundException;
use Throwable;

class LivewireException extends Exception
{
    public function render($request, Throwable $exception)
    {
        if($exception instanceof TokenMismatchException) {
            // Show a full page instead of Livewire component response
            return redirect()->route('login')->withErrors(['message' => 'Session expired. Please log in again.']);
        }
        if (
            $exception instanceof MethodNotFoundException ||
            $exception instanceof PublicPropertyNotFoundException ||
            $exception instanceof Exception // Add any other Livewire-specific error types
        ) {
            return response()->view('errors.500', ['exception' => $exception], 500);
        }

        return false;
    }
}
