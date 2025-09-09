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

    public function getAllReports(Event $event): AnonymousResourceCollection
    {
        return $this->repository->getAllReports($event);
    }

    public function findReportById(int $id): EventReport
    {
        return $this->repository->findReportById($id);
    }

    public function findReportByUuid(string $uuid): EventReport
    {
        return $this->repository->findReportByUuid($uuid);
    }

    public function findByEventUuid(string $eventUuid): Collection
    {
        return $this->repository->findByEventUuid($eventUuid);
    }


    private function findEmployeesByIds(array $ids): Collection
    {
        return Employee::whereIn('id', $ids)->get();
    }

    public function createReport(Event $event, array $data): EventReport
    {
        $data['event_id'] = $event->id; 

        if (isset($data['participants_list']) && !empty($data['participants_list']) && count($data['participants_list']) > 0) {
            $employees = $this->findEmployeesByIds($data['participants_list']);
            $data['participants_list'] = $employees->pluck('id')->toArray();
        }

        if (isset($data['tags']) && !empty($data['tags']) && count($data['tags']) > 0) {
            $data['tags'] = array_map('strtolower', $data['tags']);
        }

        // Gestion des fichiers joints
        $data = $this->handleFileUploads($data);

        return $this->repository->create($data);
    }

    public function updateReport(Event $event, EventReport $report, array $data): EventReport
    {
        if ($report->event_id !== $event->id) {
            throw new Exception('Le rapport ne correspond pas à l\'événement spécifié.');
        }

        // Gestion des fichiers joints
        $data = $this->handleFileUploads($data);

        return $this->repository->update($report, $data);
    }

    public function validateReport(Event $event, EventReport $report): EventReport
    {
        if ($report->event_id !== $event->id) {
            throw new Exception('Le rapport ne correspond pas à l\'événement spécifié.');
        }
        $report->update([
            'validated' => true,
            'validated_at' => now(),
            'validated_by' => auth()->id(),
            'status' => 'validated'
        ]);
        return $report->load('event');
    }

    public function deleteReport(int $id): bool
    {
        $report = $this->findReportById($id);
        // Supprimer les fichiers associés avant de supprimer le rapport
        $this->deleteAssociatedFiles($report);
        return $this->repository->delete($report);
    }


    protected function handleFileUpload(UploadedFile $file): string
    {
            //je veux obtenir le nom, l'extension et la date
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $date = Carbon::now()->format('Ymd_His');

            $fileName = sprintf(
                '%s_%s.%s',
                $date,
                $originalName,
                $extension
            );

            $path = Storage::disk('public')->putFileAs(
                'event_reports_attachments',
                $file,
                $fileName
            );

            return $path;
    }


    /**
     * Gère le téléversement et la mise à jour des fichiers joints.
     *
     * @param array $data Données de la requête
     * @param EventReport|null $report Rapport existant (pour mise à jour)
     * @return array Données mises à jour avec les chemins des fichiers
     */
    protected function handleFileUploads(array $data, ?EventReport $report = null): array
    {
        $updatedData = $data;

        // Gestion de document_path
        if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
            $this->deleteFileIfExists($report ? $report->document_path : null);
            $updatedData['document_path'] = $this->handleFileUpload($data['document_path']);
        }

        // Gestion de attendance_sheet
        if (isset($data['attendance_sheet']) && $data['attendance_sheet'] instanceof UploadedFile) {
            $this->deleteFileIfExists($report ? $report->attendance_sheet : null);
            $updatedData['attendance_sheet'] = $this->handleFileUpload($data['attendance_sheet']);
        }

        return $updatedData;
    }

    /**
     * Téléverse un fichier et retourne son chemin.
     *
     * @param UploadedFile $file Le fichier téléversé
     * @param string $directory Répertoire de destination
     * @return string Chemin du fichier stocké
     */
    protected function uploadFile(UploadedFile $file, string $directory): string
    {
        $fileName = time() . '_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = Storage::disk('public')->put("{$directory}/{$fileName}", $file->getContent());
        return $path ? "/storage/{$directory}/{$fileName}" : '';
    }

    /**
     * Supprime un fichier existant s'il est remplacé.
     *
     * @param string|null $filePath Chemin du fichier à supprimer
     * @return void
     */
    protected function deleteFileIfExists(?string $filePath): void
    {
        if ($filePath && Storage::disk('public')->exists(substr($filePath, 8))) { 
            Storage::disk('public')->delete(substr($filePath, 8));
        }
    }

    /**
     * Supprime les fichiers associés à un rapport avant sa suppression.
     *
     * @param EventReport $report
     * @return void
     */
    protected function deleteAssociatedFiles(EventReport $report): void
    {
        $this->deleteFileIfExists($report->document_path);
        $this->deleteFileIfExists($report->attendance_sheet);
    }

}
