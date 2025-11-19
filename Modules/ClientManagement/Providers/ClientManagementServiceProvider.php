<?php

namespace Modules\ClientManagement\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ClientManagement\Repositories\Contracts\AppointmentRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\BannerRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\ClientRepositoryInterface;
use Modules\ClientManagement\Repositories\Contracts\ConfigRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\MessageRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\ProspectingRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\TestimonialRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\TicketRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\WalletMovementRepoInterface;
use Modules\ClientManagement\Repositories\Contracts\WalletRepositoryInterface;
use Modules\ClientManagement\Repositories\Eloquent\AppointmentRepository;
use Modules\ClientManagement\Repositories\Eloquent\BannerRepository;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\ClientManagement\Repositories\Eloquent\ConfigRepository;
use Modules\ClientManagement\Repositories\Eloquent\MessageRepository;
use Modules\ClientManagement\Repositories\Eloquent\ProspectingRepository;
use Modules\ClientManagement\Repositories\Eloquent\TestimonialRepository;
use Modules\ClientManagement\Repositories\Eloquent\TicketRepository;
use Modules\ClientManagement\Repositories\Eloquent\WalletMovementRepository;
use Modules\ClientManagement\Repositories\Eloquent\WalletRepository;

class ClientManagementServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'ClientManagement';

    /**
     * @var string
     */
    protected $moduleNameLower = 'clientmanagement';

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
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(ProspectingRepoInterface::class, ProspectingRepository::class);
        $this->app->bind(WalletRepositoryInterface::class, WalletRepository::class);
        $this->app->bind(ConfigRepoInterface::class, ConfigRepository::class);
        $this->app->bind(WalletMovementRepoInterface::class, WalletMovementRepository::class);
        $this->app->bind(AppointmentRepoInterface::class, AppointmentRepository::class);
        $this->app->bind(MessageRepoInterface::class, MessageRepository::class);
        $this->app->bind(BannerRepoInterface::class, BannerRepository::class);
        $this->app->bind(TestimonialRepoInterface::class, TestimonialRepository::class);
        $this->app->bind(TicketRepoInterface::class, TicketRepository::class);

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
