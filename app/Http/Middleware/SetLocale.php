<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('locale')) {
            $locale = session()->get('locale');
            $langPath = base_path('app/Modules/CurrencyLangueage/Resources/lang/' . $locale . '.json');
            
            if (\Illuminate\Support\Facades\Schema::hasTable('addons') && 
                \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists()) {
                
                if (file_exists($langPath)) {
                    App::setLocale($locale);
                }
            }
        }

        return $next($request);
    }
}
