<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Restricts a route to users with one of the given roles, e.g. role:a,s.
 * Registration is open to everybody, so "auth" alone protects nothing.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        abort_unless($user && in_array($user->role, $roles, true), 403);

        return $next($request);
    }
}
