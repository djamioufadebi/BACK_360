<?php

namespace Modules\AbsenceManagement\Services;

use Carbon\Carbon;

class HolidayService
{
    /**
     * Retourne true si $date (Y-m-d) est fériée selon la config.
     */
    public function isHoliday(Carbon $date): bool
    {
        $y   = $date->year;
        $ymd = $date->toDateString();

        // Jours fixes (mois-jour) -> convertis pour l'année courante
        $fixed = collect(config('absence.holidays.fixed', []))
            ->map(fn (string $md) => sprintf('%d-%s', $y, $md))
            ->all();

        // Jours mouvants (Pâques + dépendances), activés via config
        $movable = $this->movableHolidays($y);

        // Surcharges par année (pour tout ce qui n’est pas calculable,
        // ex: fêtes mobiles non chrétiennes, décisions gouvernementales, etc.)
        $perYear = config("absence.holidays.years.$y", []);

        $all = array_unique(array_merge($fixed, $movable, $perYear));

        return in_array($ymd, $all, true);
    }

    /**
     * Calcule les jours fériés “mouvants” activés par la config.
     */
    protected function movableHolidays(int $year): array
    {
        $cfg   = config('absence.holidays.movable', []);
        $dates = [];

        $easter = $this->easterCarbon($year); // Date de Pâques (dimanche)
        if ($easter) {
            if ($cfg['easter_monday'] ?? false) {
                $dates[] = $easter->copy()->addDay()->toDateString();       // Lundi de Pâques
            }
            if ($cfg['ascension'] ?? false) {
                $dates[] = $easter->copy()->addDays(39)->toDateString();    // Ascension (J+39)
            }
            if ($cfg['whit_monday'] ?? false) {
                $dates[] = $easter->copy()->addDays(50)->toDateString();    // Lundi de Pentecôte (J+50)
            }
        }

        return $dates;
    }

    /**
     * Algorithme de Pâques (calendrier grégorien), renvoie un Carbon(Y-m-d).
     */
    protected function easterCarbon(int $year): ?Carbon
    {
        // Algorithme grégorien anonyme (ne dépend pas de l’extension PHP calendar)
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day)->startOfDay();
    }
}