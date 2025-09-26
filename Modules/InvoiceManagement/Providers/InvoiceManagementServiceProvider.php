<?php

namespace Modules\InvoiceManagement\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Modules\InvoiceManagement\Repositories\Eloquent\CashBoxRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\InvoiceRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\PaymentRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\ProformaRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\DeliveryNoteRepository;
use Modules\InvoiceManagement\Repositories\Contracts\DeliveryNoteRepoInterface;
use Modules\InvoiceManagement\Repositories\Eloquent\CashBoxOperationRepository;
use Modules\InvoiceManagement\Repositories\Contracts\CashBoxRepositoryInterface;
use Modules\InvoiceManagement\Repositories\Contracts\InvoiceRepositoryInterface;
use Modules\InvoiceManagement\Repositories\Contracts\PaymentRepositoryInterface;
use Modules\InvoiceManagement\Repositories\Eloquent\OperationCategoryRepository;
use Modules\InvoiceManagement\Repositories\Contracts\ProformaRepositoryInterface;
use Modules\InvoiceManagement\Repositories\Contracts\CashBoxOperationRepoInterface;
use Modules\InvoiceManagement\Repositories\Contracts\OperationCategoryRepoInterface;

class InvoiceManagementServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'InvoiceManagement';

    /**
     * @var string
     */
    protected $moduleNameLower = 'invoicemanagement';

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
        $this->app->register(RouteServiceProvider::class);
        $this->app->bind(ProformaRepositoryInterface::class, ProformaRepository::class);
        $this->app->bind(InvoiceRepositoryInterface::class, InvoiceRepository::class);
        $this->app->bind(CashBoxRepositoryInterface::class, CashBoxRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(OperationCategoryRepoInterface::class, OperationCategoryRepository::class);
        $this->app->bind(CashBoxOperationRepoInterface::class, CashBoxOperationRepository::class);
        $this->app->bind(DeliveryNoteRepoInterface::class, DeliveryNoteRepository::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'),
            $this->moduleNameLower
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/' . $this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', $this->moduleNameLower . '-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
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
        foreach (Config::get('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }

        return $paths;
    }
}
