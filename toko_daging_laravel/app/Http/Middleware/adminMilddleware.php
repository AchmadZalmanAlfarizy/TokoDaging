<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class adminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->user_type !== 'admin') {
            return redirect('/'); 
        }

        return $next($request);
    }
}
