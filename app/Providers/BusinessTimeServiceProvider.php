<?php

namespace App\Providers;

use Cmixin\BusinessTime;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class BusinessTimeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (! Carbon::hasMacro('addBusinessHours')) {
            BusinessTime::enable(Carbon::class, [
                'monday'    => ['08:00-13:00', '15:00-18:00'],
                'tuesday'   => ['08:00-13:00', '15:00-18:00'],
                'wednesday' => ['08:00-13:00', '15:00-18:00'],
                'thursday'  => ['08:00-13:00', '15:00-18:00'],
                'friday'    => ['08:00-13:00', '15:00-18:00'],
                'saturday'  => ['09:00-13:00'],
                'sunday'    => [],
            ]);
        }
    }
}
