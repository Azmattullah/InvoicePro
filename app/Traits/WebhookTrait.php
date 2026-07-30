<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait WebhookTrait
{
    /**
     * Send a webhook notification to the user's configured URL.
     *
     * @param string $event
     * @param mixed $data
     * @param \App\Models\User|null $user
     * @return void
     */
    public function notifyWebhook($event, $data, $user = null)
    {
        $user = $user ?: (auth()->check() ? auth()->user() : ($data->user ?? null));

        if (!$user) {
            return;
        }

        // Collect all target URLs
        $urls = [];
        if ($user->webhook_url) $urls[] = $user->webhook_url;
        if ($user->webhook_urls && is_array($user->webhook_urls)) {
            $urls = array_merge($urls, $user->webhook_urls);
        }
        $urls = array_unique(array_filter($urls));

        if (empty($urls)) {
            return;
        }

        foreach ($urls as $url) {
            try {
                Http::timeout(5)->post($url, [
                    'event' => $event,
                    'data' => $data,
                    'timestamp' => now()->toIso8601String(),
                ]);
            } catch (\Exception $e) {
                Log::error("Webhook failed for user {$user->id} on URL {$url} for event {$event}: " . $e->getMessage());
            }
        }
    }
}
