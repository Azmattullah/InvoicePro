<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Addon;

class EnsureDigitalProductsEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isActive = Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists();

        if (!$isActive) {
            return response()->json([
                'success' => false,
                'message' => 'The Digital Products module is currently disabled by the administrator.'
            ], 403);
        }

        return $next($request);
    }
}
