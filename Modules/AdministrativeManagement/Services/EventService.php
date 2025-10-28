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
                $data['start_time'] = $start;
                $data['end_time']   = $end;
                $data['schedule_option'] = $schedule['schedule_option'] ?? null;
            } else {
                $data['start_time'] = null;
                $data['end_time']   = null;
            }

            $event = $this->event_repository->create($data);
            if (isset($data['employees']) && !empty($data['employees'])) {
                $this->addRecipient($event, $data['employees']);
            }

            return $event->fresh('recipients');
        });
    }

    private function boundariesFromSchedule(array $schedule): array
    {
        $currentDate = null;
        $startTime = null;
        $endTime = null;


        foreach ($schedule['dates'] as $row) {
            $currentDate = Carbon::createFromFormat('Y-m-d', $row['date']);
            $s = Carbon::createFromFormat('H:i:s', $row['start_time']);
            $e = Carbon::createFromFormat('H:i:s', $row['end_time']);
            $currentDate->setTime($s->hour, $s->minute);
            if (!$startTime || $s->lt($startTime)) $startTime = $s;
            if (!$endTime  || $e->gt($endTime))  $endTime  = $e;
        }
        return [$startTime?->toDateTimeString(), $endTime?->toDateTimeString()];
    }


    public function updateEvent(Event $event, array $data)
    {
        return DB::transaction(function () use ($event, $data) {

            $schedule = $data['event_schedule'] ?? null;

            if ($schedule && !empty($schedule['dates'])) {
                [$start, $end] = $this->boundariesFromSchedule($schedule);
                $data['start_time'] = $start;
                $data['end_time']   = $end;
                $data['schedule_option'] = $schedule['schedule_option'] ?? null;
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
}
