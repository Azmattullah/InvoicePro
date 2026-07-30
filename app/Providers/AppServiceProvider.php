<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Event Registration
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\SendDynamicEmail::class,
            \App\Listeners\SendDynamicEmailListener::class,
        );

        // Register Observers
        \App\Models\Invoice::observe(\App\Observers\InvoiceObserver::class);

        if (config('app.env') === 'production' && env('FORCE_HTTPS', false)) {
            URL::forceScheme('https');
        }

        if (Schema::hasTable('settings')) {
            $settings = Setting::all()->pluck('value', 'key')->toArray();
            
            $smtpConfig = [
                'transport' => 'smtp',
                'host' => $settings['mail_host'] ?? config('mail.mailers.smtp.host'),
                'port' => $settings['mail_port'] ?? config('mail.mailers.smtp.port'),
                'encryption' => $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption'),
                'username' => $settings['mail_username'] ?? config('mail.mailers.smtp.username'),
                'password' => $settings['mail_password'] ?? config('mail.mailers.smtp.password'),
                'timeout' => null,
                'local_domain' => env('MAIL_EHLO_DOMAIN'),
            ];

            // Decrypt password if it was saved encrypted
            if (!empty($smtpConfig['password'])) {
                try {
                    $smtpConfig['password'] = Crypt::decryptString($smtpConfig['password']);
                } catch (\Exception $e) {
                    // Use original if not encrypted
                }
            }

            // Apply global configuration
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp' => $smtpConfig,
                'mail.from.address' => $settings['mail_from_address'] ?? config('mail.from.address'),
                'mail.from.name' => $settings['site_name'] ?? config('mail.from.name'),
            ]);
        }
    }
}
