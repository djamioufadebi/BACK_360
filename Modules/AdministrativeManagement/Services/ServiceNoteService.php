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
        DB::beginTransaction();

        //si content est vide ou null, et que document_path est vide ou null, on ne peut pas créer la note
        if((empty($data['content']) || $data['content'] === null) && (empty($data['document_path']) || $data['document_path'] === null)) {
            throw new BusinessRuleException('Le contenu de la note ne peut pas être vide');
        }

        $note = $this->service_note_repository->create($data);

        if ($data['audience_type'] === 'public') {
            $this->addRecipients($note, $this->getAllEmployeeIds());
        } else {
            if (isset($data['employees']) && count($data['employees']) > 0) {
                $this->addRecipients($note, $data['employees']);
            }
        }

        DB::commit();
        return $note->fresh(['recipients', 'document']);
    }


    protected function getAllEmployeeIds(): array
    {
        return Employee::all()->pluck('id')->toArray();
    }


    public function findNoteByUuid($uuid): ServiceNote
    {
        return $this->service_note_repository->findByUuid($uuid);
    }




    public function updateNote(ServiceNote $note, array $data): ServiceNote
    {
        DB::beginTransaction();
        $note = $this->service_note_repository->update($note, $data);

        if ($data['audience_type'] === 'public') {
            $employees = $this->getAllEmployeeIds();
            $this->synchronizeRecipients($note, $employees);
        } elseif ($data['audience_type'] === 'private' && isset($data['employees'])) {
            $this->synchronizeRecipients($note, $data['employees']);
        }
        DB::commit();
        return $note->fresh(['recipients']);
    }

    public function deleteNote(ServiceNote $note): bool
    {
        $note->recipients()->detach();
        $note->delete();
        return true;
    }

    public function sendNotification(ServiceNote $note, array $employees, string $action)
    {
        $employeesData = $this->findEmployees($employees);
        foreach ($employeesData as $employee) {
            $emailData = [
                'note_title' => $note->title,
                'content' => $note->content,
                'action' => $action,
                //l'url de la note depuis le front-end
                //review.inov2b.com/service-notes/detail/a4b47941-3dcf-4d6e-8166-af33d7abd893 : config('bp.frontend_url')
                'url' => config('bp.frontend_url') . 'service-notes/detail/' . $note->uuid,
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'document_path' => $note->document_path,
                'published_at' => $action === 'published' && $note->published_at ? $note->published_at->format('d/m/Y H:i') : null,
                'expiration_date' =>  $action === 'published' && $note->expiration_date ? $note->expiration_date->format('d/m/Y H:i') : null,
                'observation' => $action === 'cancelled' && $note->observation ? $note->observation : null
            ];
    
            if($employee->email) {
                Mail::to($employee->email)->send(new ServiceNoteMail($note, $emailData));
            }
        }
    }


    public function findEmployees(array $employees): Collection
    {
        $employees =Employee::whereIn('id', $employees)->get();
        return $employees;
    }


    /**
     * Publie ou dépublie une note de service
     *
     * @throws BusinessRuleException
     */
    public function publishNote(ServiceNote $note, array $data): ServiceNote
    {
        return DB::transaction(function () use ($note, $data) {

            if ($note->is_cancelled) {
                throw new BusinessRuleException('Impossible de publier une note annulée');
            }

            if (!$note->is_active) {
                throw new BusinessRuleException('Impossible de publier une note désactivée');
            }

            if ($note->is_published) {

                $note->update([
                    'published_at'   => null,
                    // 'expiration_date'=> null,
                    'status'         => 'draft',
                    'is_published'   => false,
                ]);

                return $note->fresh(['recipients']);
            }

            

            $expirationDate = $data['expiration_date'] ?? $note->expiration_date;

            if (!$expirationDate) {
                throw new BusinessRuleException('La date d\'expiration est obligatoire');
            }

            if (Carbon::parse($expirationDate)->isPast()) {
                throw new BusinessRuleException('La date d\'expiration ne peut pas être dans le passé');
            }

            // Mise à jour de la note
            $note->update([
                'published_at'    => now(),
                'expiration_date' => $expirationDate,
                'status'          => 'published',
                'is_published'    => true,
            ]);

            /**
             * Gestion des destinataires
             */
            if (!empty($data['employees'])) {
                $this->synchronizeRecipients($note, $data['employees']);
            }

            $recipients = $note->recipients()->pluck('employee_id')->toArray();

            if (!empty($recipients)) {
                $this->sendNotification($note, $recipients, 'published');
            }

            return $note->fresh(['recipients']);
        });
    }


    /**
     * Annule une note.
     */
    public function cancelNote(ServiceNote $note, array $data): ServiceNote
    {
        return DB::transaction(function () use ($note, $data) {
            $data['observation'] = $data['observation'] ?? null;
            $note->update([
                'published_at' => null,
                'is_published' => false,
                'is_cancelled' => true,
                'cancelled_at' => now(),
                'status' => 'cancelled',
                'observation' => $data['observation'],
            ]); 

            // Envoyer une notification d'annulation à tous les destinataires
            $allRecipients = $note->recipients()->pluck('employee_id')->toArray();
            if (!empty($allRecipients) ) {
                $this->sendNotification($note, $allRecipients, 'cancelled');
            }
            
            return $note->fresh(['recipients']);

        });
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
        $this->service_note_repository->attachRecipients($note, $employees);
        return $note->fresh('recipients');
    }
    
    /**
     * Synchronise les participants d'une note (supprime ceux qui ne sont plus dans la liste).
     *
     * @param ServiceNote $note La note concernée.
     * @param array $employeeUuids Les UUIDs des employés à conserver.
     * @return ServiceNote La note mise à jour.
     */
    public function synchronizeRecipients(ServiceNote $note, array $employees): ServiceNote
    {
        $this->service_note_repository->synchronizeRecipients($note, $employees);
        return $note->fresh('recipients');
    }


    public function removeRecipients(ServiceNote $note, array $employees): ServiceNote
    {
        $this->service_note_repository->detachRecipients($note, $employees);
        return $note->fresh('recipients');
    }
}
