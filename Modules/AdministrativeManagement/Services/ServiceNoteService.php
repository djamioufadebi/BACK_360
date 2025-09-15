<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\FileManagement\Services\DocumentService;
use Modules\HRManagement\Services\NotificationService;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Modules\AdministrativeManagement\Emails\ServiceNoteMail;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\ServiceNoteRepository;

class ServiceNoteService
{


    public function __construct(protected ServiceNoteRepository $service_note_repository, protected NotificationService $notificationService, protected DocumentService $document_service) {}


    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        return $this->service_note_repository->all($request);
    }

    public function createNote(array $data) : ServiceNote
    {
        $note = $this->service_note_repository->create($data);

        if ($data['audience_type'] === 'public') {
            $this->addRecipients($note, $this->getAllEmployeeIds());
        } else {
            if (isset($data['employees']) && count($data['employees']) > 0) {
                $this->addRecipients($note, $data['employees']);
            }
        }

        return $note->fresh(['recipients', 'document']);
    }
    // public function createNote(array $data) : ServiceNote
    // {
    //     if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
    //         $document = $this->document_service->createDocument($data['document_path'], 'service_notes_attachments', $data['title']);
    //         $data['document_path'] = $document->path;
    //     } 
    //     // elseif (isset($data['document_path']) && is_string($data['document_path'])) {
    //     //     if (!Storage::disk('public')->exists($data['document_path'])) {
    //     //         throw new Exception('Fichier joint introuvable.');
    //     //     }
    //     // }
    //     $note = $this->service_note_repository->create($data);

    //     //si la note est de type "public" on ajoute tous les employés
    //     if ($data['audience_type'] === 'public') {
    //         $this->addRecipients($note, $this->getAllEmployees());
    //     } else {
    //         if (isset($data['employees']) && count($data['employees']) > 0) {
    //             $this->addRecipients($note, $data['employees']);
    //         }
    //     }

    //     return $note->fresh(['recipients']);
    // }

    protected function getAllEmployeeIds(): array
    {
        return Employee::all()->pluck('id')->toArray();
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
                'service_notes_attachments',
                $file,
                $fileName
            );

            return $path;
    }


    public function findNoteByUuid($uuid): ServiceNote
    {
        return $this->service_note_repository->findByUuid($uuid);
    }


    public function updateNote(ServiceNote $note, array $data): ServiceNote
    {
        // if (isset($data['document_path']) && $data['document_path'] instanceof UploadedFile) {
        //     // Supprimer l'ancien fichier s'il existe
        //     if ($note->document_path && Storage::disk('public')->exists($note->document_path)) {
        //         Storage::disk('public')->delete($note->document_path);
        //     }
        //     $data['document_path'] = $this->handleFileUpload($data['document_path']);
        // }

        $note->service_note_repository->update($note, $data);
        if (isset($data['employees'])) {
            $this->addRecipients($note, $data['employees']);
        }
        return $note->fresh(['recipients']);
    }

    public function deleteNote(ServiceNote $note): bool
    {
        $note->recipients()->detach();
        $note->delete();
        return true;
    }

    /**
     * Envoi de notification via le service de notification
     */
    public function sendNotification(ServiceNote $note, array $employees, string $action)
    {
        // Récupération des employés findEmployees
        $employeesData = $this->findEmployees($employees);
        foreach ($employeesData as $employee) {
            $emailData = [
                'note_title' => $note->title,
                'content' => $note->content,
                'action' => $action,
                'url' => url('/service-notes/' . $note->uuid),
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'document_path' => $note->document_path,
                'published_at' => $action === 'published' && $note->published_at ? $note->published_at->format('d/m/Y H:i') : null,
                'expiration_date' =>  $action === 'published' && $note->expiration_date ? $note->expiration_date->format('d/m/Y H:i') : null
            ];
    
            Mail::to($employee->email)->queue(new ServiceNoteMail($note, $emailData));
        }
    }


    public function findEmployees(array $employees): Collection
    {
        $employees =Employee::whereIn('id', $employees)->get();
        return $employees;
    }

    /**
     * Publie une note.
     *
     * @param ServiceNote $note La note à publier.
     * @param array $data Les données de la note.
     * @return ServiceNote La note publiée.
     */
    public function publishNote(ServiceNote $note, array $data): ServiceNote
    {
        if ($note->is_published) {
            $note->update([
                'published_at' => null,
                'expiration_date' => null,
                'status' => 'unpublished',
                'is_published' => false,
            ]);
            $note->recipients()->detach();
            return $note->fresh(['recipients']);
        }
        $note->update([
            'published_at' => now(),
            'expiration_date' => $data['expiration_date'],
            'status' => 'published',
            'is_published' => true,
        ]);
        
        $allRecipients = [];

        if (!empty($data['employees']) && isset($data['employees']) && count($data['employees']) > 0) {
           $this->addRecipients($note, $data['employees']);
        }

        $allRecipients = $note->recipients()->pluck('employee_id')->toArray();

        // Envoyer une notification de publication à tous les destinataires
        if (!empty($allRecipients)) {
            $this->sendNotification($note, $allRecipients, 'published');
        }

        return $note->fresh(['recipients']);
    }

    /**
     * Désactive une note.
     */
    public function disableNote(ServiceNote $note): ServiceNote
    {
        if ($note->is_active) {
            $note->update([
                'is_active' => false,
                'status' => 'disabled',
                'is_published' => false
            ]);
            $note->recipients()->detach();
        }
        else {
            $note->update([
                'is_active' => true,
                'status' => 'enabled',
                'is_published' => false
            ]);
        }
        return $note->fresh(['recipients']);
    }


    /**
     * Vérifie et désactive les notes expirées.
     */
    public function checkExpiredNotes()
    {
        $expiredNotes = ServiceNote::where('is_published', true)
            ->where('is_active', true)
            ->whereNotNull('expiration_date')
            ->where('expiration_date', '<', now())
            ->get();

        foreach ($expiredNotes as $note) {
            $note->update([
                'is_active' => false,
                'status' => 'disabled',
                'is_published' => false
            ]);
            Log::info('Note expirée désactivée', ['uuid' => $note->uuid, 'expiration_date' => $note->expiration_date]);
        }

        return count($expiredNotes);
    }

    /**
     * Désactive automatiquement les notes dont la date d'expiration est dépassée.
     */
    public function disableExpiredNotes()
    {

        $expiredNotes = ServiceNote::where('is_published', true)
            ->where('is_active', true)
            ->whereNotNull('expiration_date')
            ->where('expiration_date', '<', now())
            ->get();

        foreach ($expiredNotes as $note) {
            $note->update([
                'is_active' => false,
                'status' => 'disabled',
                'updated_at' => now()
            ]);
            Log::info('Note expirée désactivée automatiquement', ['uuid' => $note->uuid, 'expiration_date' => $note->expiration_date]);
        }

        return count($expiredNotes);
    }

    /**
     * Ajoute des participants à une note.
     *
     * @param ServiceNote $note La note concernée.
     * @param array $employeeUuids Les UUIDs des employés à ajouter.
     * @return ServiceNote La note mise à jour avec les nouveaux participants.
     */
    public function addRecipients(ServiceNote $note, array $employees): ServiceNote
    {
        //Pour envoyer la notification d'ajout
        //$this->sendNotification($note, $employees, 'added');
        $this->service_note_repository->attachRecipients($note, $employees);
        return $note->fresh('recipients');
    }


    /**
     * Supprime un ou plusieurs participants d'une note.
     *
     * @param ServiceNote $note La note concernée.
     * @param array $participantUuids Les UUIDs des participants à supprimer.
     * @return ServiceNote La note mise à jour sans les participants supprimés.
     * @throws Exception Si aucun participant n'est trouvé.
     */
    public function removeRecipients(ServiceNote $note, array $employees): ServiceNote
    {
        //Pour envoyer la notification de retrait
        //$this->sendNotification($note, $employees, 'removed');
        $this->service_note_repository->detachRecipients($note, $employees);
        return $note->fresh('recipients');
    }
}
