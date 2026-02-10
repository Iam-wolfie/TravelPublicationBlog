<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

//nag aaccess or check if the role is existing
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
