<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceModeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip maintenance check if maintenance mode is disabled
        if (setting('maintenance_mode', '0') !== '1') {
            return $next($request);
        }

        // Bypass for admin routes
        if ($request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        // Bypass for login/logout routes
        if ($request->is('login') || $request->is('logout')) {
            return $next($request);
        }

        // Return maintenance view or abort
        if (view()->exists('errors.active_maintenance')) {
            return response()->view('errors.active_maintenance', [], 503);
        }

        return abort(503, 'System Under Maintenance');
    }
}
