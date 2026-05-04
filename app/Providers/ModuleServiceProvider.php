<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // 
    }

    public function boot()
    {
        $modules = array_map('basename', glob(app_path('Modules/*'), GLOB_ONLYDIR));

        foreach ($modules as $module) {
            if (file_exists(app_path("Modules/{$module}/routes.php"))) {
                $this->loadRoutesFrom(app_path("Modules/{$module}/routes.php"));
            }

            if (is_dir(app_path("Modules/{$module}/views"))) {
                $this->loadViewsFrom(app_path("Modules/{$module}/views"), $module);
            }
        }
    }
}