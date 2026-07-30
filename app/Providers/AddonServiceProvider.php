<?php

namespace App\Providers;

use App\Models\Addon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;

class AddonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!$this->app->runningInConsole()) {
            if (Schema::hasTable('addons')) {
                // Ensure CurrencyLangueage is active by default in the database if it's in app/Modules
                $this->ensureDefaultModules();

                $activeAddons = Addon::where('is_active', true)->get();

                foreach ($activeAddons as $addon) {
                    $addonPath = base_path($addon->path);
                    
                    // Load Translations - Support both old and new structure
                    $langPath = File::isDirectory($addonPath . '/Resources/lang') ? $addonPath . '/Resources/lang' : $addonPath . '/resources/lang';
                    if (File::isDirectory($langPath)) {
                        $this->loadJsonTranslationsFrom($langPath);
                    }

                    // Load Views - Support both old and new structure
                    $viewPath = File::isDirectory($addonPath . '/Resources/views') ? $addonPath . '/Resources/views' : $addonPath . '/resources/views';
                    if (File::isDirectory($viewPath)) {
                        $this->loadViewsFrom($viewPath, $addon->name);
                    }

                    // Load Routes - Support both old and new structure
                    $routePath = File::exists($addonPath . '/Routes/web.php') ? $addonPath . '/Routes/web.php' : $addonPath . '/routes/web.php';
                    if (File::exists($routePath)) {
                        $this->loadRoutesFrom($routePath);
                    }

                    // Load Migrations if they exist in the module
                    $migrationPath = $addonPath . '/Database/Migrations';
                    if (File::isDirectory($migrationPath)) {
                        $this->loadMigrationsFrom($migrationPath);
                    }
                }
            }
        }
    }

    protected function ensureDefaultModules(): void
    {
        $defaultModules = ['CurrencyLangueage'];
        foreach ($defaultModules as $moduleName) {
            $modulePath = 'app/Modules/' . $moduleName;
            if (File::isDirectory(base_path($modulePath))) {
                $manifestPath = base_path($modulePath . '/module.json');
                if (File::exists($manifestPath)) {
                    $data = json_decode(File::get($manifestPath), true);
                    
                    // Only create if not exists, do not force is_active true if already exists
                    if (!Addon::where('name', $moduleName)->exists()) {
                        Addon::create([
                            'name' => $moduleName,
                            'version' => $data['version'] ?? '1.0.0',
                            'description' => $data['description'] ?? '',
                            'path' => $modulePath,
                            'is_active' => true,
                        ]);
                    }
                }
            }
        }
    }
}
