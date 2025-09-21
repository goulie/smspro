<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOtpIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && is_null(auth()->user()->email_verified_at)) {
            auth()->logout();
            return redirect()->route('page.otp')->with('warning', 'Vous devez valider votre compte.');
        }

        return $next($request);
    }
}
