<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureActivePlan
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Check if user is logged in and has a pending subscription
        if ($user && $user->role === 'user' && $user->subscription && $user->subscription->status === 'pending') {
            // Allow them to see the subscription page itself so they can see the status
            if ($request->routeIs('user.subscription.*')) {
                return $next($request);
            }

            return redirect()->route('user.subscription.index')->with('error', 'Untill plan request approve can not create anything');
        }

        return $next($request);
    }
}
