<?php

namespace Modules\MailManagement\Providers;

use Cmixin\BusinessTime;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class MailManagementServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'MailManagement';

    /**
     * @var string
     */
    protected $moduleNameLower = 'mailmanagement';

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->registerConfig();

        $this->bootBusinessTime();

        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower.'.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower
        );

        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/business-time.php'),
            'mailmanagement-business'
        );
    }

    protected function bootBusinessTime()
    {
        $carbonClass = Carbon::class;

        $config = config("mailmanagement.business-time");

        // Si la config est absente (ex: cache config), on met un fallback
        if (!$config || !isset($config['monday'])) {
            $config = [
                'monday'    => ['08:00-13:00', '15:00-18:00'],
                'tuesday'   => ['08:00-13:00', '15:00-18:00'],
                'wednesday' => ['08:00-13:00', '15:00-18:00'],
                'thursday'  => ['08:00-13:00', '15:00-18:00'],
                'friday'    => ['08:00-13:00', '15:00-18:00'],
                'saturday'  => ['09:00-13:00'],
                'sunday'    => [],
                'holidays'  => ['region' => 'benin', 'with-weekend' => true],
            ];
        }

        BusinessTime::enable($carbonClass, $config);
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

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
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }

        return $paths;
    }
}
