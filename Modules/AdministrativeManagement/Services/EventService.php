<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventRepository;

class EventService
{
    protected EventRepository $repository;

    public function __construct(EventRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        return $this->repository->getAllEvents($request);
    }

    public function createEvent(array $data)
    {
        try {
            $event = $this->repository->createEvent($data);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($event, $data['employee_uuids']);
            }
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de la création de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function findEventByUuid($uuid)
    {
        return $this->repository->findEventByUuid($uuid);
    }

    public function findEmployeeIds(array $employeeUuids)
    {
        try {
            $employees = Employee::whereIn('uuid', $employeeUuids)->get();
            if ($employees->count() != count($employeeUuids)) {
                throw new Exception('Un ou plusieurs employés non trouvés.');
            }
            return $employees->pluck('id')->toArray();
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des identifiants des employés: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les identifiants des employés.');
        }
    }

    /**
     * Ajouter des participants à un événement.
     */
    public function addParticipants(Event $event, array $employeeUuids)
    {
        try {

            // Récupérer les employee_ids existants pour éviter les doublons
            $existingEmployeeIds = $event->recipients()->pluck('employee_id')->toArray();
            $newEmployeeIds = array_diff($this->findEmployeeIds($employeeUuids), $existingEmployeeIds);

            if (!empty($newEmployeeIds)) {
                $recipientsData = array_map(fn($employeeId) => ['employee_id' => $employeeId], $newEmployeeIds);
                $event->recipients()->createMany($recipientsData); // Insérer uniquement les nouveaux
            }
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            throw new Exception('Impossible d\'ajouter les participants.');
        }
    }

    /**
     * Supprimer un participant d'un événement.
     */
    public function removeParticipant(Event $event, array $participantUuids)
    {
        try {
            $participantId = $this->findEmployeeIds($participantUuids);
            if ($event->recipients()->where('employee_id', $participantId)->exists()) {
                $event->recipients()->detach($participantId);
                return $event->load('recipients.employee');
            }
            throw new Exception('Participant non trouvé.');
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du participant: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le participant.');
        }
    }

    public function updateEvent($uuid, array $data)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update($data);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($event, $data['employee_uuids']);
            }
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            if (!$event) {
                throw new Exception('Événement non trouvé');
            }

            // Supprimer les enregistrements liés dans event_recipients
            $event->recipients()->delete();

            // Supprimer l'événement lui-même
            $event->delete();

            Log::info('Événement supprimé avec succès', ['uuid' => $uuid]);
            return true;
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function createReport($uuid, array $data)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            DB::beginTransaction();

            $reportData = $data;
            $reportData['event_uuid'] = $event->uuid;

            // Conversion des chaînes séparées par des virgules en tableaux
            $arrayFields = ['agenda_items', 'decisions', 'participants_list', 'follow_up_actions', 'tags'];
            foreach ($arrayFields as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $reportData[$field] = array_filter(array_map('trim', explode(',', $data[$field])));
                }
            }

            // Gestion des fichiers
            if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
                $reportData['document_path'] = $this->storeFile($data['document_path'], 'reports/documents');
            }
            if (isset($data['attendance_sheet']) && $data['attendance_sheet'] instanceof UploadedFile) {
                $reportData['attendance_sheet'] = $this->storeFile($data['attendance_sheet'], 'reports/attendance');
            }

            $report = $this->repository->createReport($event->id, $reportData);
            DB::commit();

            return $report->load('event');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du rapport: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateReport($uuid, array $data)
    {
        try {
            // Vérification explicite de l'existence du rapport
            $report = EventReport::where('uuid', $uuid)->firstOrFail();
            if (!$report) {
                throw new Exception('Rapport non trouvé');
            }

            DB::beginTransaction();

            $updateData = $data;

            // Conversion des chaînes séparées par des virgules en tableaux
            $arrayFields = ['agenda_items', 'decisions', 'participants_list', 'follow_up_actions', 'tags'];
            foreach ($arrayFields as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $updateData[$field] = array_filter(array_map('trim', explode(',', $data[$field])));
                }
            }

            // Gestion des fichiers : remplacement ou suppression si vide
            if (isset($data['document_path'])) {
                if ($data['document_path'] instanceof UploadedFile) {
                    $this->deleteFileIfExists($report->document_path);
                    $updateData['document_path'] = $this->storeFile($data['document_path'], 'reports/documents');
                } elseif (empty($data['document_path'])) {
                    $this->deleteFileIfExists($report->document_path);
                    $updateData['document_path'] = null;
                }
            }

            if (isset($data['attendance_sheet'])) {
                if ($data['attendance_sheet'] instanceof UploadedFile) {
                    $this->deleteFileIfExists($report->attendance_sheet);
                    $updateData['attendance_sheet'] = $this->storeFile($data['attendance_sheet'], 'reports/attendance');
                } elseif (empty($data['attendance_sheet'])) {
                    $this->deleteFileIfExists($report->attendance_sheet);
                    $updateData['attendance_sheet'] = null;
                }
            }

            // Mise à jour du rapport
            $report->update($updateData);
            DB::commit();

            Log::info('Rapport mis à jour avec succès', ['uuid' => $uuid]);
            return $report->load('event');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du rapport: ' . $e->getMessage());
            throw $e;
        }
    }

    /*public function updateReport($uuid, array $data)
    {
        try {
            $report = EventReport::where('uuid', $uuid)->firstOrFail();
            DB::beginTransaction();

            $updateData = array_filter($data, function ($key) {
                return !in_array($key, ['document_path', 'attendance_sheet']);
            }, ARRAY_FILTER_USE_KEY);

            // Gestion des fichiers
            if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
                $this->deleteFileIfExists($report->document_path);
                $updateData['document_path'] = $this->storeFile($data['document_path'], 'reports/documents');
            }
            if (isset($data['attendance_sheet']) && $data['attendance_sheet'] instanceof UploadedFile) {
                $this->deleteFileIfExists($report->attendance_sheet);
                $updateData['attendance_sheet'] = $this->storeFile($data['attendance_sheet'], 'reports/attendance');
            }

            $report->update($updateData);
            DB::commit();

            return $report->load('event');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du rapport: ' . $e->getMessage());
            throw $e;
        }
    }*/

    /*public function createReport($uuid, array $data)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            DB::beginTransaction();

            $reportData = $data;
            $reportData['event_uuid'] = $event->uuid;

            // Gestion des fichiers
            if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
                $reportData['document_path'] = $this->storeFile($data['document_path'], 'reports/documents');
            }
            if (isset($data['attendance_sheet']) && $data['attendance_sheet'] instanceof UploadedFile) {
                $reportData['attendance_sheet'] = $this->storeFile($data['attendance_sheet'], 'reports/attendance');
            }

            $report = $this->repository->createReport($event->id, $reportData);
            DB::commit();

            return $report->load('event');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du rapport: ' . $e->getMessage());
            throw $e;
        }
    }*/



    protected function storeFile($file, $directory)
    {
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $fileName, 'public');
        return '/storage/' . $path;
    }

    protected function deleteFileIfExists($path)
    {
        if ($path && Storage::disk('public')->exists(ltrim($path, '/storage/'))) {
            Storage::disk('public')->delete(ltrim($path, '/storage/'));
        }
    }

    public function publishEvent($uuid, array $data)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'published_by' => auth()->id(),
                'is_published' => true,
                'status' => 'published',
                'published_at' => now()
            ]);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($event, $data['employee_uuids']);
            }
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de la publication de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function disableEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'is_active' => false,
                'status' => 'disabled'
            ]);
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de la désactivation de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getEventParticipants($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            return $event->recipients()->with('employee')->get();
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des participants de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }


    //enable event
    public function enableEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'is_active' => true,
                'status' => 'enabled'
            ]);
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'activation de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function startEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'is_active' => true,
                'is_started' => true,
                'start_time' => now(),
                'status' => 'started'
            ]);
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors du démarrage de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function archiveEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'is_archived' => true,
                'archived_at' => now(),
                'archived_by' => auth()->id()
            ]);
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'archivage de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }

    public function completeEvent($uuid)
    {
        try {
            $event = $this->findEventByUuid($uuid);
            $event->update([
                'is_active' => false,
                'end_time' => now(),
                'completed_by' => auth()->id()
            ]);
            return $event->load('recipients.employee');
        } catch (Exception $e) {
            Log::error('Erreur lors de la complétion de l\'événement: ' . $e->getMessage());
            throw $e;
        }
    }
}
