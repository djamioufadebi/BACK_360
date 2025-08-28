<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\ServiceNoteRepository;


class ServiceNoteService
{


    public function __construct(protected ServiceNoteRepository $service_note_repository) {}

    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        return $this->service_note_repository->all($request);
    }

    public function createNote(array $data)
    {
        $note = $this->service_note_repository->create($data);
        
        if (isset($data['employees']) && count($data['employees']) > 0) {
            $this->addRecipients($note, $data['employees']);
        }
        return $note->fresh(['recipients']);
    }

    public function findNoteByUuid($uuid): ServiceNote
    {
        return $this->service_note_repository->findByUuid($uuid);
    }


    public function updateNote(ServiceNote $note, array $data): ServiceNote
    {

        $note->update($data);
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
                'updated_at' => now()
            ]);
            $note->recipients()->detach();
            return $note->fresh(['recipients']);
        }
        $note->update([
            'published_at' => now(),
            'expiration_date' => $data['expiration_date'],
            'status' => 'published',
            'is_published' => true,
            'updated_at' => now()
        ]);

        if (!empty($data['employees'])) {
            $this->addRecipients($note, $data['employees']);
        }

        return $note->fresh(['recipients.employee']);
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
     * Supprime un ou plusieurs participants d'une note.
     *
     * @param ServiceNote $note La note concernée.
     * @param array $participantUuids Les UUIDs des participants à supprimer.
     * @return ServiceNote La note mise à jour sans les participants supprimés.
     * @throws Exception Si aucun participant n'est trouvé.
     */
    public function removeRecipients(ServiceNote $note, array $employees): ServiceNote
    {
        $this->service_note_repository->detachRecipients($note, $employees);
        return $note->fresh('recipients');
    }
}
