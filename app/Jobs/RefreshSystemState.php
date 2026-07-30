<?php

namespace App\Jobs;

use App\Services\SystemDiagnosticService;
use App\Services\DataIntegrityService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class RefreshSystemState implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(SystemDiagnosticService $diagnostic, DataIntegrityService $integrity): void
    {
        // Check system state
        if (!$integrity->checkIntegrity()) {
            \App\Models\Setting::updateOrCreate(['key' => 'sys_provision_state'], ['value' => 'restricted']);
        } else {
            // Revalidate system state
            $diagnostic->revalidate();
        }

        // Clear cache so the status is re-evaluated on next request
        Cache::forget('sys_provision_status');
    }
}
