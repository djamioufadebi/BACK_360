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
    public function __construct(protected EventRepository $event_repository) {}

    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        return $this->event_repository->all($request);
    }

    public function createEvent(array $data): Event
    {
        $event = $this->event_repository->create($data);
        if (isset($data['employees']) && !empty($data['employees'])) {
            $this->addRecipient($event, $data['employees']);
        }
        return $event->fresh('recipients');
    }

    public function updateEvent(Event $event, array $data)
    {
        $event->update(array_diff_key($data, ['employees' => '']));
        if (isset($data['employees']) && !empty($data['employees'])) {
            $event->recipients()->sync($data['employees']);
        }
        return $event->fresh('recipients');
    }

    public function deleteEvent(Event $event): bool
    {
        $event->recipients()->detach();
        $event->delete();
        return true;
    }

    public function findEventByUuid($uuid): Event
    {
        return $this->event_repository->findByUuid($uuid);
    }

    public function addRecipient(Event $event, array $employeeIds): Event
    {
        $event->recipients()->attach($employeeIds);
        return $event->fresh('recipients');
    }

    public function removeRecipient(Event $event, array $employeeIds): Event
    {
        $event->recipients()->detach($employeeIds);
        return $event->fresh('recipients.');
    }
    public function createReport(Event $event, array $data): EventReport
    {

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

        $report = $this->event_repository->createReport($event, $reportData);
        DB::commit();

        return $report->fresh('event');
    }

    public function updateReport(EventReport $report, array $data): EventReport
    {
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

        return $report->fresh('event');
    }


    private function storeFile($file, $directory)
    {
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $fileName, 'public');
        return '/storage/' . $path;
    }

    private function deleteFileIfExists($path)
    {
        if ($path && Storage::disk('public')->exists(ltrim($path, '/storage/'))) {
            Storage::disk('public')->delete(ltrim($path, '/storage/'));
        }
    }

    public function publishEvent(Event $event, array $data): Event
    {
        $event->update([
            'published_by' => auth()->id(),
            'is_published' => true,
            'status' => 'published',
            'published_at' => now()
        ]);
        //il faut sync les recipients avec les employees s'ils sont fournis et s'ils existent déjà dans la table "event_recipients" dans la base de données
        if (isset($data['employees']) && !empty($data['employees'])) {
            $event->recipients()->sync($data['employees']);
        }
        return $event->fresh('recipients');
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

    public function enableEvent(Event $event): Event
    {
        $event->update([
            'is_active' => true,
            'status' => 'enabled'
        ]);
        return $event->fresh('recipients');
    }

    //enable event
    public function startEvent(Event $event): Event
    {
        $event->update([
            'is_active' => true,
            'is_started' => true,
            'start_time' => now(),
            'status' => 'started'
        ]);
        return $event->fresh('recipients');
    }

    public function stopEvent(Event $event): Event
    {
        $event->update([
            'is_active' => true,
            'is_started' => false,
            'end_time' => now(),
            'status' => 'stopped'
        ]);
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
