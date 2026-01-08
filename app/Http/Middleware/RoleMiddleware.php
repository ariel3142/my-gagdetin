<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        // cek sudah login?
        if (!Auth::check()) {
            return redirect('/login');
        }

        // cek role
        if (Auth::user()->role !== $role) {
            abort(403);
        }

        return $next($request);
    }
}
