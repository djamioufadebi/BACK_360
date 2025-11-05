<?php

namespace Modules\Audit\Providers;

use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'Audit';

    /**
     * @var string
     */
    protected $moduleNameLower = 'audit';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();

        // Charge les migrations du module (si tu en ajoutes côté Audit)
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));

        // Abonne le subscriber qui loggue toutes les modifs/suppressions/restaurations
        if (class_exists(\Modules\Audit\Listeners\ModelActivitySubscriber::class)) {
            $this->app['events']->subscribe(\Modules\Audit\Listeners\ModelActivitySubscriber::class);
        }

        // En console : publie la config dédiée + enregistre la commande de purge si disponible
        if ($this->app->runningInConsole()) {
            // Tag dédié pour publier vers config/audit.php
            $this->publishes([
                module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
            ], 'audit-config');

            if (class_exists(\Modules\Audit\Console\PruneActivityLogs::class)) {
                $this->commands([
                    \Modules\Audit\Console\PruneActivityLogs::class,
                ]);
            }
        }
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        // Si tu as un RouteServiceProvider pour ce module, on le garde
        if (class_exists(\Modules\Audit\Providers\RouteServiceProvider::class)) {
            $this->app->register(\Modules\Audit\Providers\RouteServiceProvider::class);
        }

        // merge la config du module => accessible via config('audit.*')
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'),
            $this->moduleNameLower
        );
    }

    /**
     * Register config (compatibilité avec publish par défaut de nwidart).
     */
    protected function registerConfig(): void
    {
        // Tag "config" (générique nwidart)
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath   = resource_path('views/modules/' . $this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', $this->moduleNameLower . '-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/' . $this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'));
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }
        return $paths;
    }
}
