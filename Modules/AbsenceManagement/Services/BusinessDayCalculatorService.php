<?php

namespace Modules\AbsenceManagement\Services;

use Carbon\Carbon;
use Modules\AbsenceManagement\Entities\AbsenceType;

class BusinessDayCalculatorService
{
    public function __construct(protected HolidayService $holidayService) {}

    /**
     * Calcule end_date et return_date à partir de start_date + requested_days
     */
    public function calculateDates(Carbon $startDate, int $requestedDays, AbsenceType $type): array
    {
        $excludeWeekends = (bool) $type->exclude_weekends;
        $excludeHolidays = (bool) $type->exclude_holidays;

        // Validation : start_date doit être un jour ouvré
        if ($excludeWeekends && $this->isWeekend($startDate)) {
            throw new \InvalidArgumentException('La date de début ne peut pas tomber un week-end.');
        }

        if ($excludeHolidays && $this->holidayService->isHoliday($startDate)) {
            throw new \InvalidArgumentException('La date de début ne peut pas être un jour férié.');
        }

        $current = $startDate->copy();
        $counted = 0;

        // Si le jour de début est exclu, on avance
        if (!$this->isBusinessDay($current, $excludeWeekends, $excludeHolidays)) {
            $current = $this->nextBusinessDay($current, $excludeWeekends, $excludeHolidays);
        } else {
            $counted = 1;
        }

        while ($counted < $requestedDays) {
            $current->addDay();
            if ($this->isBusinessDay($current, $excludeWeekends, $excludeHolidays)) {
                $counted++;
            }
        }

        $endDate = $current->copy();
        $returnDate = $this->nextBusinessDay($endDate, $excludeWeekends, $excludeHolidays);

        return [
            'end_date' => $endDate?->format('Y-m-d'),
            'return_date' => $returnDate?->format('Y-m-d'),
            'business_days_counted' => $counted,
        ];
    }

    /**
     * Compte les jours ouvrés entre start et end (inclusif)
     */
    public function countBusinessDays(Carbon $start, Carbon $end, AbsenceType $type): int
    {
        $excludeWeekends = (bool) $type->exclude_weekends;
        $excludeHolidays = (bool) $type->exclude_holidays;

        $days = 0;
        $current = $start->copy();

        while ($current->lte($end)) {
            if ($this->isBusinessDay($current, $excludeWeekends, $excludeHolidays)) {
                $days++;
            }
            $current->addDay();
        }

        return $days;
    }

    private function isBusinessDay(Carbon $date, bool $excludeWeekends, bool $excludeHolidays): bool
    {
        $isWeekend = $this->isWeekend($date);
        $isHoliday = $excludeHolidays && $this->holidayService->isHoliday($date);

        return (!$excludeWeekends || !$isWeekend) && !$isHoliday;
    }

    private function isWeekend(Carbon $date): bool
    {
        return in_array($date->dayOfWeekIso, [6, 7]); // Samedi = 6, Dimanche = 7
    }

    private function nextBusinessDay(Carbon $date, bool $excludeWeekends, bool $excludeHolidays): Carbon
    {
        $next = $date->copy()->addDay();
        $attempts = 0;

        while ($attempts < 30) {
            if ($this->isBusinessDay($next, $excludeWeekends, $excludeHolidays)) {
                return $next;
            }
            $next->addDay();
            $attempts++;
        }

        return $next;
    }
}