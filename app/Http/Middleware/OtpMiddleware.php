<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OtpMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('otp_pending')) {
            if (!$request->routeIs('auth.otp.*') && 
                !$request->routeIs('logout') && 
                !$request->routeIs('admin.back-to-admin')) {
                return redirect()->route('auth.otp.form');
            }
        }

        return $next($request);
    }
}
