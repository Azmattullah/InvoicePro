<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;
use App\Jobs\RefreshSystemState;

Schedule::job(new RefreshSystemState)->daily();
Schedule::command('invoices:generate-recurring')->daily();
Schedule::command('invoices:send-reminders')->everyMinute();
Schedule::command('queue:work --stop-when-empty')->everyMinute();

