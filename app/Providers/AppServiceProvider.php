<?php

namespace App\Providers;

use Laravel\Passport\Passport;
use App\Observers\SectionObserver;
use Illuminate\Support\ServiceProvider;
use Modules\TaskManagement\Entities\Section;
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
    public function boot(): void {
        Section::observe(SectionObserver::class);

    }
}
