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
use Modules\HRmanagement\Services\NotificationService;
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

        if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
            $data['document_path'] = $this->handleFileUpload($data['document_path']);
        }

        return $event->fresh('recipients');
    }

    /**
     * Gestion du téléchargement du fichier document_path
     */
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
                'event_attachments',
                $file,
                $fileName
            );

            return $path;
    }

    public function updateEvent(Event $event, array $data)
    {
        $event->update(array_diff_key($data, ['employees' => '']));
        if (isset($data['employees']) && !empty($data['employees'])) {
            $event->recipients()->sync($data['employees']);
        }

        $allRecipients = $event->recipients()->pluck('employee_id')->toArray();

        if (!empty($allRecipients)) {
            $this->sendNotification($event, $allRecipients, 'updated');
        }
       
        return $event->fresh('recipients');
    }

    public function deleteEvent(Event $event): bool
    {
        $event->recipients()->detach();
        $event->delete();
        return true;
    }

    public function findEmployees(array $employees): Collection
    {
        $employees =Employee::whereIn('id', $employees)->get();
        return $employees;
    }

    /**
     * Envoi de notification via le service de notification
     */
    // public function sendNotification(Event $event, array $employees, string $action)
    // {
    //     $this->notificationService->sendNotification(
    //         $event,
    //         $employees,
    //         $action,
    //         EventMail::class,
    //         function (array $baseData, $employee, $event) use ($action) {
    //             return array_merge($baseData, [
    //                 'event_title' => $event->title,
    //                 'description' => $event->description,
    //                 'url' => url('/events/' . $event->uuid),
    //                 'published_at' => $action === 'published' && $event->published_at ? $event->published_at->format('d/m/Y H:i') : null,
    //             ]);
    //         }
    //     );
    // }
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
            ];

            Mail::to($employee->email)->queue(new EventMail($event, $emailData));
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

    
    public function createReport(Event $event, array $data): EventReport
    {

        $reportData = $data;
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

        return $report->fresh();
    }

    public function updateReport(EventReport $report, array $data): EventReport
    {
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

        return $report->event->fresh('reports');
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
        if (!$event->is_published) {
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

            $allRecipients = $event->recipients()->pluck('employee_id')->toArray();

            if (!empty($allRecipients)) {
                $this->sendNotification($event, $allRecipients, 'published');
            }

        }
        else {
            $event->update([
                'status' => 'unpublished',
                'is_published' => false,
                'published_at' => null
            ]);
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
        }
        else {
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
