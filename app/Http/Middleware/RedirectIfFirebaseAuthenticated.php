<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfFirebaseAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('firebase_uid')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
