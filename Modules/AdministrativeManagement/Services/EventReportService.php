<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Carbon\Carbon;

use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Enums\EventType;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventReportRepository;
use Modules\MailManagement\Entities\Contact;

class EventReportService
{
    public function __construct(protected EventReportRepository $repository) {}

    /**
     * Récupère tous les rapports d'un événement.
     */
    public function getAllReports(Event $event): AnonymousResourceCollection
    {
        return $this->repository->getAllReports($event);
    }

    /**
     * Recherche un rapport par son ID.
     */
    public function findReportById(int $id): EventReport
    {
        return $this->repository->findReportById($id);
    }

    /**
     * Recherche un rapport par son UUID.
     */
    public function findReportByUuid(string $uuid): EventReport
    {
        return $this->repository->findReportByUuid($uuid);
    }

    /**
     * Recherche les rapports par l'UUID de l'événement.
     */
    public function findByEventUuid(string $eventUuid): Collection
    {
        return $this->repository->findByEventUuid($eventUuid);
    }

    /**
     * Recherche les employés par leurs IDs.
     */
    private function findEmployeesByIds(array $ids): Collection
    {
        return Employee::whereIn('id', $ids)->get();
    }

    /**
     * Crée un rapport d'événement.
     */
    public function createReport(Event $event, array $data): EventReport
    {
        return DB::transaction(function () use ($event, $data) {
            $data['event_id'] = $event->id;
            $data['event_type'] = $event->type;
            $attendance = [];

            if (isset($data['attendance_sheet']) && !empty($data['attendance_sheet'])) {
                foreach ($data['attendance_sheet'] as $particip) {
                    if (isset($particip['uuid']) && $particip['uuid'] !== "" && !str_starts_with($particip['uuid'], 'ext-')) {
                        $attendance[] = [
                            'uuid'   => $particip['uuid'],
                            'status' => $particip['status'] ?? '-',
                        ];
                    } else {
                        $contact = Contact::create([
                            'full_name'   => $particip['name'] ?? '—',
                            'type'        => "partner",
                            'organization' => $particip['entreprise'] ?? null,
                            'phone'       => $particip['phone'] ?? null,
                            'email'       => $particip['email'] ?? null,
                            'type_client' => "partner",
                            'created_by'  => auth()->id(),
                        ]);
                        $attendance[] = [
                            'uuid'   => $contact->uuid,
                            'status' => $particip['status'] ?? '-',
                        ];
                    }
                }
            }


            if (isset($data['extra_participants']) && !empty($data['extra_participants'])) {
                foreach ($data['extra_participants'] as $participant) {
                    if (!isset($participant['uuid'])) {
                        // Créer le participant dans contact
                        $contact = Contact::create([
                            'full_name' => $participant['nom'],
                            'type' => "partner",
                            'function' => $participant['fonction'],
                            'organization' => $participant['entreprise'],
                            'phone' => $participant['phone'],
                            'email' => $participant['email'],
                            'type_client' => "partner",
                            'created_by' => auth()->id(),
                        ]);
                        $attendance[] = $contact->uuid;
                    }
                }
            }

            $data['attendance_sheet'] = $attendance;
            return $this->repository->create($data);
        });
    }

    /**
     * Met à jour un rapport d'événement.
     */
    public function updateReport(Event $event, EventReport $report, array $data): EventReport
    {
        return DB::transaction(function () use ($event, $report, $data) {
            $data['event_type'] = $event->type;

            if (isset($data['attendance_sheet']) || isset($data['extra_participants'])) {
                $data['attendance_sheet'] = $this->processAttendanceData($data);
                $data['extra_participants'] = []; 
            }

            return $this->repository->update($report, $data);
        });
    }

    private function processAttendanceData(array $data): array
    {
        $attendance = [];

        // Traitement de la liste principale
        if (isset($data['attendance_sheet']) && !empty($data['attendance_sheet'])) {
            foreach ($data['attendance_sheet'] as $particip) {
                // Si c'est un UUID valide (Interne ou Contact existant)
                if (isset($particip['uuid']) && $particip['uuid'] !== "" && !str_starts_with($particip['uuid'], 'ext-')) {
                    $attendance[] = [
                        'uuid'   => $particip['uuid'],
                        'status' => $particip['status'] ?? '-',
                    ];
                } else {
                    // Si pas d'UUID, c'est un externe ajouté manuellement dans la liste principale
                    // On crée un Contact pour lui
                    $contact = Contact::create([
                        'full_name'    => $particip['name'] ?? '—',
                        'type'         => "partner",
                        'organization' => $particip['entreprise'] ?? null,
                        'phone'        => $particip['phone'] ?? null,
                        'email'        => $particip['email'] ?? null,
                        'type_client'  => "partner",
                        'created_by'   => auth()->id(),
                    ]);
                    
                    $attendance[] = [
                        'uuid'   => $contact->uuid,
                        'status' => $particip['status'] ?? '-',
                    ];
                }
            }
        }

        // Traitement des "Nouveaux participants" (extra_participants)
        // Ils sont fusionnés dans la liste de présence principale en tant que Contacts
        if (isset($data['extra_participants']) && !empty($data['extra_participants'])) {
            foreach ($data['extra_participants'] as $participant) {
                // On évite les doublons si le frontend renvoie aussi l'UUID
                if (!isset($participant['uuid']) || empty($participant['uuid'])) {
                    $contact = Contact::create([
                        'full_name'    => $participant['nom'],
                        'type'         => "partner",
                        'function'     => $participant['fonction'] ?? null,
                        'organization' => $participant['enterprise'] ?? null, // Attention à la clé 'enterprise' vs 'entreprise'
                        'phone'        => $participant['phone'] ?? null,
                        'email'        => $participant['email'] ?? null,
                        'type_client'  => "partner",
                        'created_by'   => auth()->id(),
                    ]);
                    
                    $attendance[] = [
                        'uuid'   => $contact->uuid,
                        'status' => $participant['status'] ?? 'present',
                    ];
                }
            }
        }

        return $attendance;
    }

    /**
     * Valide un rapport d'événement.
     */
    public function validateReport(Event $event, EventReport $report): EventReport
    {
        return DB::transaction(function () use ($event, $report) {
            if ($report->event_id !== $event->id) {
                throw new Exception('Le rapport ne correspond pas à l\'événement spécifié.');
            }
            $report->update([
                'validated' => true,
                'validated_at' => now(),
                'validated_by' => auth()->id(),
                'status' => 'validated',
            ]);
            return $report->load('event');
        });
    }

    /**
     * Supprime un rapport d'événement.
     */
    public function deleteReport(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $report = $this->findReportById($id);
            return $this->repository->delete($report);
        });
    }

    /**
     * Gère les données spécifiques à l'événement.
     */
    protected function handleEventSpecificData(array $data, string $eventType): array
    {
        $updatedData = $data;
        switch ($eventType) {
            case 'training':
                $updatedData = array_merge($updatedData, [
                    'trainer_feedback' => $data['trainer_feedback'] ?? [],
                    'certification_results' => $data['certification_results'] ?? [],
                    'training_evaluation' => $data['training_evaluation'] ?? [],
                    'attendance_record' => $data['attendance_record'] ?? [],
                ]);
                break;

            case 'conference':
                $updatedData = array_merge($updatedData, [
                    'speaker_feedback' => $data['speaker_feedback'] ?? [],
                    'attendance_statistics' => $data['attendance_statistics'] ?? [],
                    'sponsor_feedback' => $data['sponsor_feedback'] ?? [],
                    'live_stream_metrics' => $data['live_stream_metrics'] ?? [],
                    'guest_feedback' => $data['guest_feedback'] ?? [],
                ]);
                break;

            case 'meeting':
            case 'party':
                $updatedData = array_merge($updatedData, [
                    'start_time' => $data['start_time'] ?? '',
                    'end_time' => $data['end_time'] ?? '',
                ]);
                break;
        }

        return $updatedData;
    }



    public function generateReportPdf(EventReport $report): string
    {
        //charger toutes les relations 
        $report->load('validator', 'creator', 'event', 'event.reporter', 'event.moderator', 'event.trainer', 'event.host', 'event.participants', 'event.document');

        $pdf = Pdf::loadView('administrative-management::event_reports.report-pdf', [
            'report' => $report,
        ]);
        return $pdf->output();
    }

    public function generateDynamicReport(Event $event, EventReport $report): array
    {
        $general = [
            'title'        => $event->title,
            'subject'      => $event->subject,
            'type'         => EventType::getLabel($event->type),
            'location'     => $event->location,
            'description'  => $event->description,
            'is_published' => (bool)($event->is_published ?? false),
            'reporter'     => $event->reporter?->last_name . ' ' . $event->reporter?->first_name,
            'moderator'    => $event->moderator?->last_name . ' ' . $event->moderator?->first_name,
        ];

        // Horaire effectif (commun)
        $actualSchedule = $report->actual_schedule ?: $event->event_schedule;

        $attendance = is_array($report->attendance_sheet)
            ? $report->attendance_sheet
            : json_decode($report->attendance_sheet ?? '[]', true);

        $formattedAttendance = [];
        if (!empty($attendance)) {
            foreach ($attendance as $participant) {
                $uuid = $participant['uuid'] ?? null;
                $status = $participant['status'] ?? null;
                
                // CAS 1 : C'est un externe sans UUID (Animateur/Participant externe ajouté manuellement)
                if (!$uuid) {
                    $formattedAttendance[] = [
                        'name'    => $participant['name'] ?? '—',
                        'email'   => $participant['email'] ?? '—',
                        'company' => 'Externe', // Ou une autre valeur par défaut
                        'type'    => 'Externe',
                        'status'  => ucfirst($status ?? '—'),
                    ];
                    continue; // On passe au suivant
                }

                // CAS 2 : C'est un interne ou un contact avec UUID
                // Trouver la personne (Employé ou Contact)
                $p = Employee::where('uuid', $uuid)->first()
                    ?? Contact::where('uuid', $uuid)->first();

                if ($p) {
                    $companyName = '—';
                    if ($p instanceof Employee) {
                        $companyName = 'Interne';
                    } elseif ($p instanceof Contact) {
                        $companyName = $p->company?->name ?? ($p?->organization ?? '—');
                    }

                    $formattedAttendance[] = [
                        'name'    => $p->full_name
                            ?? trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? ''))
                            ?: '—',
                        'email'   => $p->email ?? '—',
                        'company' => $companyName,
                        'type'    => $p instanceof Employee
                            ? 'Interne'
                            : 'Externe',
                        'status'  => ucfirst($status ?? '—'),
                    ];
                }
            }
        }
        // On remplace le tableau brut par le tableau formaté
        $attendance = $formattedAttendance;

        // Nouveaux participants (commun)
        $extraParticipants = is_array($report->external_participants)
            ? $report->external_participants
            : json_decode($report->external_participants ?? '[]', true);


        $viewName = 'administrativemanagement::event_reports.event_report';
        $viewData = [];

        if ($event->type === 'conference_communication' || $event->type === 'sensibilisation') {
            $viewName = 'administrativemanagement::event_reports.conference_report';

            $viewData['conference'] = [
                'objective'       => $report->objective,
                'results'         => $report->results,
                'recommandations' => $report->recommandations,
                'proceedings'     => $report->proceedings,
            ];
        } elseif ($event->type === EventType::training) {
            $viewName = 'administrativemanagement::event_reports.training_report'; // Nouveau template

            $viewData['training'] = [
                'objective'     => $report->objective,
                'proceedings'   => $report->proceedings,
                'evaluation'    => $report->evaluation,
                'results'       => $report->results,
                'difficulties'  => $report->difficulties,
                'recommandations' => $report->recommandations,
            ];
        } else {

            // Points discutés
            $viewData['discussionPoints'] = is_array($report->discussion_points)
                ? $report->discussion_points
                : json_decode($report->discussion_points ?? '[]', true);

            // Actions de suivi
            $actions = is_array($report->follow_up_actions)
                ? $report->follow_up_actions
                : json_decode($report->follow_up_actions ?? '[]', true);

            if (!empty($actions)) {
                foreach ($actions as &$action) {
                    $assigneeUuid = $action['assignee_uuid'] ?? null;
                    if ($assigneeUuid) {
                        $person = Employee::where('uuid', $assigneeUuid)->first()
                            ?? Contact::where('uuid', $assigneeUuid)->first();

                        if ($person) {
                            $action['action'] = $action['action'] ?? '—';
                            $action['assignee_name'] = $person->full_name ?? ($person->first_name . ' ' . $person->last_name ?? '—');
                            $action['assignee_email'] = $person->email ?? '—';
                            $action['due_date'] = $action['due_date'] ?? '—';
                        }
                    }
                }
                unset($action);
            }
            $viewData['actions'] = $actions;
        }
        Log::info($general);
        $allData = array_merge($viewData, [
            'general'           => $general,
            'event'             => $event,
            'report'            => $report,
            'actualSchedule'    => $actualSchedule,
            'attendance'        => $attendance,
            'extraParticipants' => $extraParticipants,
        ]);

        $pdf = Pdf::loadView($viewName, $allData)->setPaper('a4'); // <-- $viewName est dynamique
        $filename = 'Rapport-' . Str::slug($event->title) . '-' . ($report->code ?? $report->uuid) . '.pdf';

        return [
            'pdf'      => $pdf,
            'filename' => $filename,
        ];
    }
}
