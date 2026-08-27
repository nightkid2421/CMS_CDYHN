<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, \Closure $next, string ...$guards): mixed
    {
        foreach ($guards as $guard) {
            if (\Illuminate\Support\Facades\Auth::guard($guard)->check()) {
                return redirect()->route('dashboard');
            }
        }
        return $next($request);
    }
}
