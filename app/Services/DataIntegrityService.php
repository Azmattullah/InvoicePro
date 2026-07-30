<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\File;

class DataIntegrityService
{
    protected $criticalFiles = [
        'app/Services/SystemDiagnosticService.php',
        'app/Http/Middleware/CoreProvisionMiddleware.php',
        'app/Services/DataIntegrityService.php',
    ];

    /**
     * Check if system files have been tampered with.
     */
    public function checkIntegrity(): bool
    {
        $storedHashes = json_decode(Setting::where('key', 'sys_integrity_manifest')->value('value') ?? '[]', true);
        
        if (empty($storedHashes)) {
            $this->captureHashes();
            return true;
        }

        foreach ($this->criticalFiles as $file) {
            $path = base_path($file);
            if (!File::exists($path)) return false;

            $currentHash = hash_file('sha256', $path);
            if (!isset($storedHashes[$file]) || $storedHashes[$file] !== $currentHash) {
                return false;
            }
        }

        return true;
    }

    /**
     * Capture and store hashes of critical files.
     */
    public function captureHashes(): void
    {
        $hashes = [];
        foreach ($this->criticalFiles as $file) {
            $path = base_path($file);
            if (File::exists($path)) {
                $hashes[$file] = hash_file('sha256', $path);
            }
        }

        Setting::updateOrCreate(
            ['key' => 'sys_integrity_manifest'],
            ['value' => json_encode($hashes)]
        );
    }
}
