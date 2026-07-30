<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('api')
                ->prefix('mobile')
                ->group(base_path('routes/mobile.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(\App\Http\Middleware\CoreProvisionMiddleware::class);

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'active_plan' => \App\Http\Middleware\EnsureActivePlan::class,
            'auth.client' => \App\Http\Middleware\AuthenticateClient::class,
            'api_auth' => \App\Http\Middleware\ApiAuthMiddleware::class,
            'otp' => \App\Http\Middleware\OtpMiddleware::class,
            'demo' => \App\Http\Middleware\DemoModeMiddleware::class,
            'set_locale' => \App\Http\Middleware\SetLocale::class,
            'digital_products_enabled' => \App\Http\Middleware\EnsureDigitalProductsEnabled::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'mobile/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
