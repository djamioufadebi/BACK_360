<?php

namespace Modules\MailManagement\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;
use Cmixin\BusinessTime;

class BusinessTimeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Activation unique
        if (!Carbon::hasMacro('addBusinessHours')) {
            BusinessTime::enable(
                Carbon::class,
                config('mailmanagement.business-time.business_hours', 
                [
                    'monday'    => ['08:00-13:00', '15:00-18:00'],
                    'tuesday'   => ['08:00-13:00', '15:00-18:00'],
                    'wednesday' => ['08:00-13:00', '15:00-18:00'],
                    'thursday'  => ['08:00-13:00', '15:00-18:00'],
                    'friday'    => ['08:00-13:00', '15:00-18:00'],
                    'saturday'  => ['09:00-13:00'],
                    'sunday'    => [],
                ])
            );
        }
    }
}
