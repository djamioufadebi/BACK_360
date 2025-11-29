<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('notes:check-expired')
                 ->hourly();
        $schedule->command('notes:disable-expired')
                 ->hourly();

        $schedule->command('mail:check-deadlines')->dailyAt('08:00');

        // Exécute la vérification toutes les 10 minutes
        $schedule->command('mail:check-submissions')->everyTenMinutes();

        //  $schedule->command('maintenance:alerts')->daily();
        $schedule->command('maintenance:alerts')
             ->dailyAt('07:00')
             ->weekdays()
             ->appendOutputTo(storage_path('logs/maintenance-alerts.log'));

    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    protected $commands = [
        \App\Console\Commands\MakeModuleRequest::class,
        \App\Console\Commands\MakeModuleInterface::class,
        \App\Console\Commands\MakeModuleRepository::class,
        \App\Console\Commands\MakeModuleService::class,
    ];
}
