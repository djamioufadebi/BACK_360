<?php

namespace Modules\MailManagement\Services;

use BusinessTime\Schedule;
use Illuminate\Support\Carbon; // <-- UTILISER CETTE CLASSE

class BusinessCalendarService
{
    protected Schedule $schedule;

    public function __construct()
    {
        $config = config('mailmanagement.business-time');

        if (empty($config)) {
            $config = [
                'monday' => ['08:00-18:00'],
                'tuesday' => ['08:00-18:00'],
                'wednesday' => ['08:00-18:00'],
                'thursday' => ['08:00-18:00'],
                'friday' => ['08:00-18:00'],
                'saturday' => [],
                'sunday' => [],
            ];
        }

        $this->schedule = Schedule::create($config);
    }

    public function addBusinessHours(Carbon $startDate, int $hours): Carbon
    {
        $deadline = $this->schedule->addOpenHours($startDate, $hours);

        return Carbon::instance($deadline);
    }
}
