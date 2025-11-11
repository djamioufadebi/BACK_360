<?php

namespace Modules\AbsenceManagement\Providers;

use Illuminate\Support\ServiceProvider;

class AbsenceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Fusionner la config du module dans config('absence')
        $this->mergeConfigFrom(__DIR__ . '/../Config/absence.php', 'absence');
    }

    public function boot(): void
    {
        // (Optionnel) Publier la config si tu veux la copier dans /config
        $this->publishes([
            __DIR__ . '/../Config/absence.php' => config_path('absence.php'),
        ], 'config');
    }
}
