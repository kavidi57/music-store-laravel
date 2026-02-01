<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $userRole = strtolower($request->user()->role->name);
        $requiredRole = strtolower($role);

        // Allow 'admin' to access 'customer' routes
        if ($requiredRole === 'customer' && $userRole === 'admin') {
            return $next($request);
        }

        if ($userRole !== $requiredRole) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
