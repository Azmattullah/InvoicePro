<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoModeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.online_demo')) {
            if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE')) {
                
                // Allow login and logout routes
                $allowedRoutes = [
                    'login',
                    'login.submit',
                    'client.login.submit',
                    'logout',
                    'client.logout',
                    'lang.switch',
                ];

                if (!$request->routeIs($allowedRoutes)) {
                    $message = __('This is a demo mode, can not update any data');
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'message' => $message
                        ], 403);
                    }

                    return back()->with('error', $message);
                }
            }
        }

        return $next($request);
    }
}
