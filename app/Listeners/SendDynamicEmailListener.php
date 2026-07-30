<?php

namespace App\Listeners;

use App\Events\SendDynamicEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\DynamicMailable;

class SendDynamicEmailListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SendDynamicEmail $event): void
    {
        try {
            Mail::to($event->recipient)->send(new DynamicMailable($event->templateKey, $event->data));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send email template [{$event->templateKey}] to {$event->recipient}: " . $e->getMessage());
        }
    }
}
