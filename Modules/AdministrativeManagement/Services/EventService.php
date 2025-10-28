<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Emails\EventMail;

use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventRepository;

class EventService
{
    public function __construct(protected EventRepository $event_repository) {}

    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        return $this->event_repository->all($request);
    }

    public function createEvent(array $data): Event
    {
        return DB::transaction(function () use ($data) {
            $schedule = $data['event_schedule'] ?? null;
            if ($schedule && !empty($schedule['dates'])) {
                [$start, $end] = $this->boundariesFromSchedule($schedule);
                $data['start_time']      = $start;
                $data['end_time']        = $end;
                $data['schedule_option'] = $schedule['schedule_option'] ?? null;

                $data['event_schedule'] = $this->formatScheduleForStorage($schedule);
            } else {
                $data['start_time'] = null;
                $data['end_time']   = null;
                $data['schedule_option'] = null;
            }


            $event = $this->event_repository->create($data);
            if (isset($data['employees']) && !empty($data['employees'])) {
                $this->addRecipient($event, $data['employees']);
            }

            return $event->fresh('recipients');
        });
    }


    public function updateEvent(Event $event, array $data)
    {
        return DB::transaction(function () use ($event, $data) {

            $schedule = $data['event_schedule'] ?? null;
            if ($schedule && !empty($schedule['dates'])) {
                [$start, $end] = $this->boundariesFromSchedule($schedule);
                $data['start_time']      = $start;
                $data['end_time']        = $end;
                $data['schedule_option'] = $schedule['schedule_option'] ?? null;

                // 🔸 Reformater pour stockage
                $data['event_schedule']  = $this->formatScheduleForStorage($schedule);
            } else {
                $data['start_time'] = null;
                $data['end_time']   = null;
                $data['schedule_option'] = null;
            }

            $event->update(array_diff_key($data, ['employees' => '']));
            if (isset($data['employees']) && !empty($data['employees'])) {
                $event->recipients()->sync($data['employees']);
            }

            $allRecipients = $event->recipients()->pluck('employee_id')->toArray();

            if (!empty($allRecipients)) {
                $this->sendNotification($event, $allRecipients, 'updated');
            }

            return $event->fresh('recipients');
        });
    }

    public function deleteEvent(Event $event): bool
    {
        $event->recipients()->detach();
        $event->delete();
        return true;
    }

    public function findEmployees(array $employees): Collection
    {
        $employees = Employee::whereIn('id', $employees)->get();
        return $employees;
    }

    /**
     * Envoi de notification via le service de notification
     */
    public function sendNotification(Event $event, array $employees, string $action)
    {
        // Récupération des employés findEmployees
        $employeesData = $this->findEmployees($employees);
        foreach ($employeesData as $employee) {
            $emailData = [
                'event' => $event,
                'action' => $action,
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'event_title' => $event->title,
                'description' => $event->description,
                'url' => url('/events/' . $event->uuid),
                'published_at' => $action === 'published' && $event->published_at ? $event->published_at->format('d/m/Y H:i') : null,
                'observation' => $action === 'cancelled' ? $event->observation : null,
            ];
            if ($employee->email) {
                Mail::to($employee->email)->send(new EventMail($event, $emailData));
            }
        }
    }

    public function findEventByUuid($uuid): Event
    {
        return $this->event_repository->findByUuid($uuid);
    }

    public function addRecipient(Event $event, array $employees): Event
    {
        $this->sendNotification($event, $employees, 'added');
        $event->recipients()->attach($employees);
        return $event->fresh('recipients');
    }

    public function removeRecipient(Event $event, array $employees): Event
    {
        $this->sendNotification($event, $employees, 'removed');
        $event->recipients()->detach($employees);

        return $event->fresh('recipients.');
    }

    public function publishEvent(Event $event, array $data): Event
    {
        $event->update([
            'published_by' => auth()->id(),
            'is_published' => true,
            'status' => 'published',
            'published_at' => now()
        ]);

        if (isset($data['employees']) && !empty($data['employees'])) {
            $event->recipients()->sync($data['employees']);
        }

        $allRecipients = $event->recipients()->pluck('employee_id')->toArray();

        if (!empty($allRecipients)) {
            $this->sendNotification($event, $allRecipients, 'published');
        }
        return $event->fresh('recipients');
    }


    public function cancelEvent(Event $event, array $data): Event
    {
        return DB::transaction(function () use ($event, $data) {

            $data['observation'] = $data['observation'] ?? null;
            $event->update(
                [
                    'published_at' => null,
                    'expiration_date' => null,
                    'is_cancelled' => true,
                    'is_published' => false,
                    'status' => 'cancelled',
                    'observation' => $data['observation'],
                ]
            );
            $allRecipients = $event->recipients()->pluck('employee_id')->toArray();
            $this->sendNotification($event, $allRecipients, 'cancelled');

            return $event->fresh('recipients');
        });
    }

    public function disableEvent(Event $event): Event
    {
        if ($event->is_active) {
            $event->update([
                'is_active' => false,
                'status' => 'disabled'
            ]);
            return $event->fresh('recipients');
        }

        $event->update([
            'is_active' => true,
            'status' => 'active'
        ]);
        return $event->fresh('recipients');
    }

    public function getEventRecipients(Event $event)
    {
        return $event->recipients()->with('employee')->get();
    }

    //enable event
    public function startEvent(Event $event): Event
    {
        if (!$event->is_started) {
            $event->update([
                'is_active' => true,
                'is_started' => true,
                'start_time' => now(),
                'status' => 'started'
            ]);
        } else {
            $event->update([
                'is_active' => true,
                'is_started' => false,
                'end_time' => now(),
                'status' => 'stopped'
            ]);
        }
        return $event->fresh('recipients');
    }

    public function archiveEvent(Event $event): Event
    {
        $event->update([
            'is_archived' => true,
            'archived_at' => now(),
            'archived_by' => auth()->id()
        ]);
        return $event->fresh('recipients.employee');
    }

    public function completeEvent(Event $event): Event
    {
        $event->update([
            'is_active' => false,
            'end_time' => now(),
            'completed_by' => auth()->id()
        ]);
        return $event->fresh('recipients.employee');
    }

    private function boundariesFromSchedule(array $schedule): array
    {
        if (empty($schedule['dates']) || !is_array($schedule['dates'])) {
            return [null, null];
        }

        $tz   = $schedule['timezone'] ?? config('app.timezone', 'UTC'); // optionnel
        $minS = null; // Carbon|null
        $maxE = null; // Carbon|null

        foreach ($schedule['dates'] as $row) {
            [$start, $end] = $this->extractStartEnd($row, $tz, $schedule['schedule_option'] ?? null);

            // Ignore les lignes incomplètes ou incohérentes
            if (!$start || !$end) {
                continue;
            }
            if ($end->lte($start)) {
                // si tu préfères lever une exception, fais-le ici
                continue;
            }

            if (!$minS || $start->lt($minS)) $minS = $start;
            if (!$maxE || $end->gt($maxE))   $maxE = $end;
        }

        return [
            $minS?->copy()->format('H:i:s'),
            $maxE?->copy()->format('H:i:s'),
        ];
    }

    private function extractStartEnd(array $row, string $tz, ?string $option = null): array
    {
        // 1) Déjà normalisé
        if (isset($row['start_datetime'], $row['end_datetime'])) {
            try {
                $s = Carbon::createFromFormat('H:i:s', trim($row['start_datetime']), $tz);
                $e = Carbon::createFromFormat('H:i:s', trim($row['end_datetime']),   $tz);
                return [$s, $e];
            } catch (\Throwable $ignored) {
                return [null, null];
            }
        }

        // petit utilitaire local
        $combine = function (?string $date, ?string $time) use ($tz): ?Carbon {
            if (!$date || !$time) return null;
            try {
                return Carbon::parse(trim($date) . ' ' . trim($time), $tz);
            } catch (\Throwable $ignored) {
                return null;
            }
        };

        // 2) single_dates : une seule date + 2 heures
        if ($option === 'single_dates' || isset($row['date_of_day'])) {
            $s = $combine($row['date_of_day'] ?? null, $row['start_time'] ?? null);
            $e = $combine($row['date_of_day'] ?? null, $row['end_time']   ?? null);
            return [$s, $e];
        }

        // 3) periods (forme propre imbriquée)
        if (isset($row['start']) || isset($row['end'])) {
            $s = $combine($row['start']['date'] ?? null, $row['start']['start_time'] ?? null);
            $e = $combine($row['end']['date']   ?? null, $row['end']['end_time']     ?? null);
            return [$s, $e];
        }

        // 4) periods (forme aplatie - préfixes)
        if (isset($row['start_date']) || isset($row['end_date'])) {
            $s = $combine(
                $row['start_date'] ?? null,
                $row['start_start_time'] ?? ($row['start_time'] ?? null)
            );
            $e = $combine(
                $row['end_date'] ?? null,
                $row['end_end_time'] ?? ($row['end_time'] ?? null)
            );
            return [$s, $e];
        }

        return [null, null];
    }

    private function formatScheduleForStorage(array $schedule): array
    {
        $option = $schedule['schedule_option'] ?? null;
        $tz     = $schedule['timezone'] ?? config('app.timezone', 'UTC');

        $out = [
            'schedule_option' => $option,
            'dates' => [],
        ];
        if (isset($schedule['timezone'])) {
            $out['timezone'] = $schedule['timezone'];
        }

        foreach ($schedule['dates'] as $row) {
            // On garantit qu'on a bien des datetimes normalisés
            if (!isset($row['start_datetime'], $row['end_datetime'])) {
                // fallback: on reconstruit via extractStartEnd()
                [$s, $e] = $this->extractStartEnd($row, $tz, $option);
                if (!$s || !$e) continue;
                $sd = $s->format('H:i:s');
                $ed = $e->format('H:i:s');
            } else {
                $sd = trim($row['start_datetime']);
                $ed = trim($row['end_datetime']);
            }

            if ($option === 'single_dates') {
                $out['dates'][] = [
                    'date'            => substr($sd, 0, 10),
                    'start_datetime'  => $sd,
                    'end_datetime'    => $ed,
                ];
            } elseif ($option === 'periods') {
                $out['dates'][] = [
                    'start_date'      => substr($sd, 0, 10),
                    'end_date'        => substr($ed, 0, 10),
                    'start_datetime'  => $sd,
                    'end_datetime'    => $ed,
                ];
            } else {
                // Sécurité: si l'option est inconnue, on garde le format minimal
                $out['dates'][] = [
                    'start_datetime' => $sd,
                    'end_datetime'   => $ed,
                ];
            }
        }

        return $out;
    }
}
