<?php

namespace Modules\MailManagement\Providers;

use Illuminate\Support\Carbon; // La classe utilisée par Laravel
use Illuminate\Support\ServiceProvider;
use Cmixin\BusinessTime;

class BusinessTimeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // On utilise l'alias global de Laravel pour être certain de cibler la bonne classe
        $carbonClass = Carbon::class;

        if (!$carbonClass::hasMacro('addBusinessHours')) {
            // Récupération de la config avec fallback en dur pour éviter les crashs
            $config = config('mailmanagement::business-time') ?: [
                'monday'    => ['08:00-13:00', '15:00-18:00'],
                'tuesday'   => ['08:00-13:00', '15:00-18:00'],
                'wednesday' => ['08:00-13:00', '15:00-18:00'],
                'thursday'  => ['08:00-13:00', '15:00-18:00'],
                'friday'    => ['08:00-13:00', '15:00-18:00'],
                'saturday'  => ['09:00-13:00'],
                'sunday'    => [],
                'holidays'  => ['region' => 'benin', 'with-weekend' => true],
            ];

            BusinessTime::enable($carbonClass, $config);
        }
    }
}