<?php

namespace App\Providers;

use Carbon\Carbon;
use Cmixin\BusinessTime;
use Illuminate\Support\ServiceProvider;

class CarbonBusinessTimeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Activation unique, précoce et idempotente
        if (! Carbon::hasMacro('addBusinessHours')) {
            BusinessTime::enable(Carbon::class, [
                'monday' => ['08:00-18:00'],
                'tuesday' => ['08:00-18:00'],
                'wednesday' => ['08:00-18:00'],
                'thursday' => ['08:00-18:00'],
                'friday' => ['08:00-18:00'],
                'saturday' => ['09:00-13:00'],
                'sunday' => [],

                'exceptions' => [
                    '01-01' => [],
                    '01-10' => [],
                    '05-01' => [],
                    '08-01' => [],
                    '08-15' => [],
                    '11-01' => [],
                    '12-25' => [],
                ],
                'holidaysAreClosed' => true,
            ]);
        }
        // if (!Carbon::hasMacro('addBusinessHours')) {
        //     BusinessTime::enable(Carbon::class, [
        //         'monday'    => ['08:00-13:00', '15:00-18:00'],
        //         'tuesday'   => ['08:00-13:00', '15:00-18:00'],
        //         'wednesday' => ['08:00-13:00', '15:00-18:00'],
        //         'thursday'  => ['08:00-13:00', '15:00-18:00'],
        //         'friday'    => ['08:00-13:00', '15:00-18:00'],
        //         'saturday'  => ['09:00-13:00'],
        //         'sunday'    => [],
        //         // Jours fériés : pas de région 'benin' officielle → à gérer manuellement ou via une liste custom
        //         // Exemple : ferme les jours fériés classiques du Bénin
        //         'exceptions' => [
        //             '01-01' => [], // Nouvel An
        //             '01-10' => [], // Vodoun
        //             '05-01' => [], // Tabaski (approximatif)
        //             '08-01' => [], // Indépendance
        //             '08-15' => [], // Assomption
        //             '11-01' => [], // Toussaint
        //             '12-25' => [], // Noël
        //             // Ajoute les autres selon besoin (dates variables comme Pâques à gérer séparément)
        //         ],
        //         'holidaysAreClosed' => true, // Ferme complètement les jours listés ci-dessus
        //     ]);
        // }
    }
}
