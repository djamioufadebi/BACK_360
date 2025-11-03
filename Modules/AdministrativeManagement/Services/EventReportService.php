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

            // if (isset($data['participants_list']) && !empty($data['participants_list'])) {
            //     $employees = $this->findEmployeesByIds($data['participants_list']);
            //     $data['participants_list'] = $employees->pluck('id')->toArray();
            // }
            // if (isset($data['tags']) && !empty($data['tags'])) {
            //     $data['tags'] = array_map('strtolower', $data['tags']);
            // }

        });
    }

    /**
     * Met à jour un rapport d'événement.
     */
    public function updateReport(Event $event, EventReport $report, array $data): EventReport
    {
        return DB::transaction(function () use ($event, $report, $data) {
            $data['event_type'] = $event->type;

            return $this->repository->update($report, $data);
        });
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
}
