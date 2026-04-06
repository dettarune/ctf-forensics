<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // kalau sudah login → langsung ke home
        if (Auth::check()) {
            return redirect('/home');
        }

        return $next($request);
    }
}
