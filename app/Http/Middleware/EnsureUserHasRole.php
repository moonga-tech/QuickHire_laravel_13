<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:admin') or middleware('role:technician,client')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! auth()->check()) {
            abort(403);
        }

        $userRole = auth()->user()->role;

        if (empty($roles) || in_array($userRole, $roles)) {
            return $next($request);
        }

        abort(403);
    }
}
