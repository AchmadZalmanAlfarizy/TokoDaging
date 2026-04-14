<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // asumsi kolom di tabel users: user_type = 'admin' / 'user'
        if (!auth()->check() || auth()->user()->user_type !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
