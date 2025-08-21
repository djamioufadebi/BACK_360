<?php

namespace App\Providers;

use Laravel\Passport\Passport;
use Illuminate\Support\ServiceProvider;
use Modules\AccessManagement\Services\FileService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(FileService::class, function () {
            return new FileService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
