<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::find(auth()->user()->id);
        if($user->hasAnyRole('admin', 'front desk')){
            return $next($request);
        }
        elseif($user->hasAnyRole('guest')){
            return redirect()->route('dashboard');
        }
        return $next($request);

    }
}
