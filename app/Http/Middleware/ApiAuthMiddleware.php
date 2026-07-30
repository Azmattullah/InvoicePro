<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');

        if (!$apiKey) {
            return response()->json(['error' => 'API Key missing'], 401);
        }

        $user = \App\Models\User::where('api_key', $apiKey)->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['error' => 'Account is inactive'], 403);
        }

        // IP Whitelist Check
        if ($user->ip_whitelist && count($user->ip_whitelist) > 0) {
            if (!in_array($request->ip(), $user->ip_whitelist)) {
                return response()->json(['error' => 'IP address not authorized: ' . $request->ip()], 403);
            }
        }

        auth()->login($user);

        return $next($request);
    }
}
