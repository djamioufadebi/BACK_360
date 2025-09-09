<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventReportRepository;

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
        $data['event_id'] = $event->id;
        $data['event_type'] = $event->type;

        if (isset($data['participants_list']) && !empty($data['participants_list'])) {
            $employees = $this->findEmployeesByIds($data['participants_list']);
            $data['participants_list'] = $employees->pluck('id')->toArray();
        }
        if (isset($data['tags']) && !empty($data['tags'])) {
            $data['tags'] = array_map('strtolower', $data['tags']);
        }
        $data = $this->handleFileUploads($data);
        $data = $this->handleEventSpecificData($data, $event->type);

        return $this->repository->create($data);
    }

    /**
     * Met à jour un rapport d'événement.
     */
    public function updateReport(Event $event, EventReport $report, array $data): EventReport
    {
        if ($report->event_id !== $event->id) {
            throw new Exception('Le rapport ne correspond pas à l\'événement spécifié.');
        }
        $data['event_type'] = $event->type;
        $data = $this->handleEventSpecificData($data, $event->type);
        $data = $this->handleFileUploads($data, $report);

        return $this->repository->update($report, $data);
    }

    /**
     * Valide un rapport d'événement.
     */
    public function validateReport(Event $event, EventReport $report): EventReport
    {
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
    }

    /**
     * Supprime un rapport d'événement.
     */
    public function deleteReport(int $id): bool
    {
        $report = $this->findReportById($id);
        $this->deleteAssociatedFiles($report);
        return $this->repository->delete($report);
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

    /**
     * Gère les fichiers uploadés.
     */
    protected function handleFileUploads(array $data, ?EventReport $report = null): array
    {
        $updatedData = $data;

        if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
            $this->deleteFileIfExists($report ? $report->document_path : null);
            $originalName = $data['document_path']->getClientOriginalName();
            $extension = $data['document_path']->getClientOriginalExtension();
            $date = Carbon::now()->format('Ymd_His');
            $fileName = sprintf('%s_%s.%s', $date, $originalName, $extension);
            $updatedData['document_path'] = Storage::disk('public')->putFileAs(
                'event_reports_attachments',
                $data['document_path'],
                $fileName
            );
        }

        if (isset($data['attendance_sheet']) && $data['attendance_sheet'] instanceof UploadedFile) {
            $this->deleteFileIfExists($report ? $report->attendance_sheet : null);
            $originalName = $data['attendance_sheet']->getClientOriginalName();
            $extension = $data['attendance_sheet']->getClientOriginalExtension();
            $date = Carbon::now()->format('Ymd_His');
            $fileName = sprintf('%s_%s.%s', $date, $originalName, $extension);
            $updatedData['attendance_sheet'] = Storage::disk('public')->putFileAs(
                'event_reports_attachments',
                $data['attendance_sheet'],
                $fileName
            );
        }

        return $updatedData;
    }

    /**
     * Supprime un fichier si il existe.
     */
    protected function deleteFileIfExists(?string $filePath): void
    {
        if ($filePath && Storage::disk('public')->exists(substr($filePath, 8))) {
            Storage::disk('public')->delete(substr($filePath, 8));
        }
    }

    /**
     * Supprime les fichiers associés au rapport.
     */
    protected function deleteAssociatedFiles(EventReport $report): void
    {
        $this->deleteFileIfExists($report->document_path);
        $this->deleteFileIfExists($report->attendance_sheet);
    }

    
}