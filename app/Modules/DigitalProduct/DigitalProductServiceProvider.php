<?php

namespace App\Modules\DigitalProduct;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class DigitalProductServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'DigitalProduct');
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');

        if (\Illuminate\Support\Facades\Schema::hasTable('addons') && \App\Models\Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists()) {
            $this->registerRoutes();
        }
    }

    protected function registerRoutes()
    {
        Route::middleware(['web', 'auth', 'role:user', 'verified', 'active_plan'])
            ->prefix('user/digital-products')
            ->name('user.digital-products.')
            ->group(__DIR__ . '/Routes/customer.php');

        Route::middleware(['web'])
            ->prefix('store')
            ->name('public.store.')
            ->group(__DIR__ . '/Routes/public.php');
    }
}
