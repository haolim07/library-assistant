<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response
    {
        // Check if the user is logged in
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Check if the user has the required role
        if (!in_array($request->user()->role, $roles, true)) {
            abort(403, 'You do not have permission to access this page.');
        }

        // Allow the request to continue
        return $next($request);
    }
}
