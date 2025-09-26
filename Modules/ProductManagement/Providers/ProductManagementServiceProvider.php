<?php

namespace Modules\ProductManagement\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ProductManagement\Console\CreateESIndexes;
use Modules\ProductManagement\Repositories\Contracts\CategoryRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\DocumentRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\OtherCaracteristicRepoInterface;
use Modules\ProductManagement\Repositories\Contracts\ProductRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\StockRemovalRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\StoreRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\SupplyRepositoryInterface;
use Modules\ProductManagement\Repositories\Contracts\SupplyRequestRepoInterface;
use Modules\ProductManagement\Repositories\Contracts\TagRepositoryInterface;
use Modules\ProductManagement\Repositories\Eloquent\CategoryRepository;
use Modules\ProductManagement\Repositories\Eloquent\DocumentRepository;
use Modules\ProductManagement\Repositories\Eloquent\OtherCaracteristicRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Repositories\Eloquent\StockRemovalRepository;
use Modules\ProductManagement\Repositories\Eloquent\StoreRepository;
use Modules\ProductManagement\Repositories\Eloquent\SupplyRepository;
use Modules\ProductManagement\Repositories\Eloquent\SupplyRequestRepository;
use Modules\ProductManagement\Repositories\Eloquent\TagRepository;

class ProductManagementServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'ProductManagement';

    /**
     * @var string
     */
    protected $moduleNameLower = 'productmanagement';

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

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateESIndexes::class,
            ]);
        }
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(OtherCaracteristicRepoInterface::class, OtherCaracteristicRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
        $this->app->bind(StoreRepositoryInterface::class, StoreRepository::class);
        $this->app->bind(DocumentRepositoryInterface::class, DocumentRepository::class);
        $this->app->bind(SupplyRepositoryInterface::class, SupplyRepository::class);
        $this->app->bind(StockRemovalRepositoryInterface::class, StockRemovalRepository::class);
        $this->app->bind(SupplyRequestRepoInterface::class, SupplyRequestRepository::class);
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
