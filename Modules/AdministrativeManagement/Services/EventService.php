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
use App\Exceptions\BusinessRuleException;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;

use Modules\AdministrativeManagement\Emails\EventMail;
use Modules\AdministrativeManagement\Enums\EventStatus;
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

            $data['is_active'] = $data['is_active'] ?? true;

            if ($schedule && !empty($schedule['dates'])) {
                [$start, $end] = $this->boundariesFromSchedule($schedule);
                $data['start_time']      = $start;
                $data['end_time']        = $end;
                $data['schedule_option'] = $schedule['schedule_option'] ?? null;

               //$data['event_schedule'] = $this->formatScheduleForStorage($schedule);                
            } else {
                $data['start_time'] = null;
                $data['end_time']   = null;
                $data['schedule_option'] = null;
            }
           // Log::info($data);

            //throw new Exception("Test exception");
            $event = $this->event_repository->create($data);
            if (isset($data['employees']) && !empty($data['employees'])) {
                $this->addRecipient($event, $data['employees']);
            }


            return $event->fresh('recipients');
        });
    }

    public function addRecipient(Event $event, array $employees): Event
    {
       // $this->sendNotification($event, $employees, 'added');
        $event->recipients()->attach($employees);
        return $event->fresh('recipients');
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

                // Reformater pour stockage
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

    private function sendNotificationForExternalRecipients(Event $event, array $external_participants, string $action, bool $isExternal = true)
    {
        foreach ($external_participants as $participant) {
            $emailData = [
                'event' => $event,
                'action' => $action,
                'participant_name' => $participant['nom'],
                'event_title' => $event->title,
                'description' => $event->description,
                ////review.inov2b.com/events/detail/a4b47941-3dcf-4d6e-8166-af33d7abd893 : config('bp.frontend_url')
                'url' => config('bp.frontend_url') . 'events/detail/' . $event->uuid,
                'published_at' => $action === 'published' && $event->published_at ? $event->published_at->format('d/m/Y H:i') : null,
                'observation' => $action === 'cancelled' ? $event->observation : null,
            ];
            if ($participant['email']) {
                Mail::to($participant['email'])->send(new EventMail($event, $emailData, $isExternal));
            }
        }
    }

    /**
     * Envoi de notification via le service de notification
     */
    public function sendNotification(Event $event, array $employees, string $action, bool $isExternal = false)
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
                'url' => config('bp.frontend_url') . 'events/detail/' . $event->uuid,
                'published_at' => $action === 'published' && $event->published_at ? $event->published_at->format('d/m/Y H:i') : null,
                'observation' => $action === 'cancelled' ? $event->observation : null,
            ];
            if ($employee->email) {
                Mail::to($employee->email)->send(new EventMail($event, $emailData, $isExternal));
            }
        }
    }

    public function findEventByUuid($uuid): Event
    {
        return $this->event_repository->findByUuid($uuid);
    }


    public function removeRecipient(Event $event, array $employees): Event
    {
        $this->sendNotification($event, $employees, 'removed');
        $event->recipients()->detach($employees);

        return $event->fresh('recipients.');
    }

    // public function publishEvent(Event $event, array $data): Event
    // {
    //     $event->update([
    //         'published_by' => auth()->id(),
    //         'is_published' => true,
    //         'status' => 'published',
    //         'published_at' => now()
    //     ]);

    //     // Récupération et notification des participants internes
    //     $allRecipients = $event->recipients()->pluck('employee_id')->toArray();

    //      if (!empty($allRecipients)) {
    //         $this->sendNotification($event, $allRecipients, 'published', false);
    //     }

    //     // Récupération et notification des participants externes
    //     $externalRecipients = $event->external_participants;
    //     if (!empty($externalRecipients)) {
    //         $this->sendNotificationForExternalRecipients($event, $externalRecipients, 'published', true);
    //     }

    //     if (isset($data['employees']) && !empty($data['employees'])) {
    //         $event->recipients()->sync($data['employees']);
    //     }       

       
    //     return $event->fresh('recipients');
    // }

    /**
     * Publie ou dépublie un événement
     *
     * @throws BusinessRuleException
     */
    public function publishEvent(Event $event, array $data): Event
    {
        return DB::transaction(function () use ($event, $data) {

            // if ($event->is_active === false) {
            //     throw new BusinessRuleException('Impossible de publier un événement désactivé');
            // }

            if ($event->is_published) {
    
                $event->update([
                    'published_at' => null,
                    'published_by' => null,
                    'is_published' => false,
                    'status'       => EventStatus::DRAFT,
                ]);
    
                return $event->fresh('recipients');
            }
    
    
            // Synchronisation des participants internes (avant notification)
            if (!empty($data['employees'])) {
                $event->recipients()->sync($data['employees']);
            }
    
            $event->update([
                'published_by' => auth()->id(),
                'published_at' => now(),
                'is_published' => true,
                'status'       => EventStatus::PUBLISHED,
            ]);
    
            // Participants internes
            $internalRecipients = $event->recipients()
                ->pluck('employee_id')
                ->toArray();
    
            if (!empty($internalRecipients)) {
                $this->sendNotification($event, $internalRecipients, 'published', false);
            }
    
            // Participants externes
            if (!empty($event->external_participants)) {
                $this->sendNotificationForExternalRecipients(
                    $event,
                    $event->external_participants,
                    'published',
                    true
                );
            }
    
            return $event->fresh('recipients');
        });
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
                    'cancelled_at' => now(),
                    'is_published' => false,
                    'status' => 'cancelled',
                    'observation' => $data['observation'],
                ]
            );
            $allRecipients = $event->recipients()->pluck('employee_id')->toArray();
            $this->sendNotification($event, $allRecipients, 'cancelled', false);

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

        $tz   = $schedule['timezone'] ?? config('app.timezone', 'UTC');
        $minS = null; // Carbon|null
        $maxE = null; // Carbon|null

        foreach ($schedule['dates'] as $row) {
            [$start, $end] = $this->extractStartEnd($row, $tz, $schedule['schedule_option'] ?? null);

            if (!$start || !$end) continue;
            if ($end->lte($start)) continue;

            if (!$minS || $start->lt($minS)) $minS = $start;
            if (!$maxE || $end->gt($maxE))   $maxE = $end;
        }

        return [
            $minS?->copy()->format('Y-m-d H:i:s'),
            $maxE?->copy()->format('Y-m-d H:i:s'),
        ];
    }

    private function extractStartEnd(array $row, string $tz, ?string $option = null): array
    {
        // 1) Forme déjà normalisée (Y-m-d H:i:s)
        if (isset($row['start_datetime'], $row['end_datetime'])) {
            $sd = trim($row['start_datetime']);
            $ed = trim($row['end_datetime']);

            // Si on ne reçoit que des "HH:MM:SS" (cas stockage), on essaie de recomposer avec la date fournie
            $isTimeOnly = preg_match('/^\d{2}:\d{2}:\d{2}$/', $sd) && preg_match('/^\d{2}:\d{2}:\d{2}$/', $ed);

            try {
                if ($isTimeOnly) {
                    // single_dates: on attend 'date'
                    if (isset($row['date'])) {
                        $s = Carbon::parse(trim($row['date']) . ' ' . $sd, $tz);
                        $e = Carbon::parse(trim($row['date']) . ' ' . $ed, $tz);
                        return [$s, $e];
                    }
                    // periods: on attend start_date/end_date
                    if (isset($row['start_date'], $row['end_date'])) {
                        $s = Carbon::parse(trim($row['start_date']) . ' ' . $sd, $tz);
                        $e = Carbon::parse(trim($row['end_date']) . ' ' . $ed, $tz);
                        return [$s, $e];
                    }
                    return [null, null]; // impossible de recomposer sans dates
                }

                $s = Carbon::createFromFormat('Y-m-d H:i:s', $sd, $tz);
                $e = Carbon::createFromFormat('Y-m-d H:i:s', $ed, $tz);
                return [$s, $e];
            } catch (\Throwable $ignored) {
                // on continue vers les autres formes
            }
        }

        // utilitaire
        $combine = function (?string $date, ?string $time) use ($tz): ?Carbon {
            if (!$date || !$time) return null;
            try {
                return Carbon::parse(trim($date) . ' ' . trim($time), $tz);
            } catch (\Throwable $ignored) {
                return null;
            }
        };

        // 2) single_dates { date_of_day, start_time, end_time }
        if ($option === 'single_dates' || isset($row['date_of_day'])) {
            $s = $combine($row['date_of_day'] ?? null, $row['start_time'] ?? null);
            $e = $combine($row['date_of_day'] ?? null, $row['end_time']   ?? null);
            return [$s, $e];
        }

        // 3) periods forme propre { start:{date,start_time}, end:{date,end_time} }
        if (isset($row['start']) || isset($row['end'])) {
            $s = $combine($row['start']['date'] ?? null, $row['start']['start_time'] ?? null);
            $e = $combine($row['end']['date']   ?? null, $row['end']['end_time']     ?? null);
            return [$s, $e];
        }

        // 4) periods forme aplatie { start_date, start_start_time, end_date, end_end_time }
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
            // On part des datetimes normalisés si présents, sinon on reconstruit
            if (
                isset($row['start_datetime'], $row['end_datetime']) &&
                preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', trim($row['start_datetime'])) &&
                preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', trim($row['end_datetime']))
            ) {
                $sd = trim($row['start_datetime']); // Y-m-d H:i:s
                $ed = trim($row['end_datetime']);
                $dateStart = substr($sd, 0, 10);
                $dateEnd   = substr($ed, 0, 10);
                $timeStart = substr($sd, 11, 8);
                $timeEnd   = substr($ed, 11, 8);
            } else {
                // fallback: reconstituer via extractStartEnd()
                [$s, $e] = $this->extractStartEnd($row, $tz, $option);
                if (!$s || !$e) continue;
                $dateStart = $s->format('Y-m-d');
                $dateEnd   = $e->format('Y-m-d');
                $timeStart = $s->format('H:i:s');
                $timeEnd   = $e->format('H:i:s');
            }

            if ($option === 'single_dates') {
                // date unique + heures
                $out['dates'][] = [
                    'date'            => $dateStart,          // YYYY-MM-DD
                    'start_datetime'  => $timeStart,          // HH:MM:SS (nom conservé comme tu veux)
                    'end_datetime'    => $timeEnd,            // HH:MM:SS
                ];
            }

            if ($option === 'periods') {
                // On essaie d'abord d'utiliser les objets conservés par la FormRequest (start_date/end_date objets)
                if (isset($row['start_date']) && is_array($row['start_date']) && isset($row['end_date']) && is_array($row['end_date'])) {
                    $out['dates'][] = [
                        'start_date' => [
                            // 👇 Si tu NE veux PAS renvoyer la clé "date", supprime la ligne suivante
                            'date'            => $row['start_date']['date'] ?? (isset($sd) ? substr($sd, 0, 10) : null),
                            'start_datetime'  => trim($row['start_date']['start_datetime'] ?? ''),
                            'end_datetime'    => trim($row['start_date']['end_datetime']   ?? ''),
                        ],
                        'end_date' => [
                            // 👇 idem, supprime "date" si tu ne la veux pas
                            'date'            => $row['end_date']['date'] ?? (isset($ed) ? substr($ed, 0, 10) : null),
                            'start_datetime'  => trim($row['end_date']['start_datetime'] ?? ''),
                            'end_datetime'    => trim($row['end_date']['end_datetime']   ?? ''),
                        ],
                    ];
                } else {
                    // Fallback: on n'a que les datetimes globaux -> on reconstruit des blocs minimalistes
                    // (on perd les heures "internes" si elles n'ont pas été envoyées côté front)
                    $dateStart = substr($sd, 0, 10);
                    $dateEnd   = substr($ed, 0, 10);
                    $timeStart = substr($sd, 11, 8);
                    $timeEnd   = substr($ed, 11, 8);

                    $out['dates'][] = [
                        'start_date' => [
                            // supprime "date" si non souhaité
                            'date'            => $dateStart,
                            'start_datetime'  => $timeStart,
                            'end_datetime'    => $timeStart, // faute d'info, on duplique
                        ],
                        'end_date' => [
                            'date'            => $dateEnd,
                            'start_datetime'  => $timeEnd,
                            'end_datetime'    => $timeEnd,
                        ],
                    ];
                }
            }
        }

        return $out;
    }
}
