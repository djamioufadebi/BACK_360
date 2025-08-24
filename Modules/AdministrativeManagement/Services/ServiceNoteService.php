<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\ServiceNoteRepository;


class ServiceNoteService
{


    public function __construct(protected ServiceNoteRepository $repository) {}

    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        return $this->repository->all($request);
    }

    public function createNote(array $data)
    {
        $note = $this->repository->create($data);
        // Gestion des destinataires selon audience_type
        if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
            $this->addParticipants($note, $data['employee_uuids']);
        }
        return $note->load('recipients');
    }


    public function findEmployeeIds(array $employeeUuids): array
    {
        $employees = Employee::whereIn('uuid', $employeeUuids)->get();
        if ($employees->count() != count($employeeUuids)) {
            throw new Exception('Un ou plusieurs employés non trouvés.');
        }
        return $employees->pluck('id')->toArray();
    }



    public function updateNote(ServiceNote $note, array $data): ServiceNote
    {

        DB::beginTransaction();
        $note->update(array_filter($data, function ($key) {
            return !in_array($key, ['employee_uuids', 'employee_uuids_to_remove']);
        }, ARRAY_FILTER_USE_KEY));

        // Gestion des destinataires selon audience_type
        if (isset($data['audience_type'])) {
            if ($data['audience_type'] === 'public') {
                $note->recipients()->detach();
            } elseif ($data['audience_type'] === 'private' && isset($data['employee_uuids'])) {
                $this->syncParticipants($note, $data['employee_uuids'], $data['employee_uuids_to_remove'] ?? []);
            }
        } elseif (isset($data['employee_uuids']) || isset($data['employee_uuids_to_remove'])) {
            // Si audience_type n'est pas modifié mais qu'on ajuste les destinataires
            $this->syncParticipants($note, $data['employee_uuids'] ?? [], $data['employee_uuids_to_remove'] ?? []);
        }

        DB::commit();

        return $note->load('recipients');
    }

    public function deleteNote(ServiceNote $note): bool
    {
        $note->recipients()->detach();
        return $note->delete();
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

        $employeeIds = !empty($data['employee_uuids']) ? $this->findEmployeeIds($data['employee_uuids']) : [];
        $note->update([
            'published_at' => now(),
            'status' => 'published',
            'is_published' => true
        ]);

        if (!empty($employeeIds)) {
            $this->addParticipants($note, $data['employee_uuids']);
        }
        return $note->load('recipients');
    }

    /**
     * Dépublie une note.
     */
    public function dispublishNote(ServiceNote $note): ServiceNote
    {
        $note->update([
            'published_at' => null,
            'status' => 'unpublished',
            'is_published' => false
        ]);
        return $note;
    }

    /**
     * Désactive une note.
     */
    public function disableNote(ServiceNote $note): ServiceNote
    {
        $note->update([
            'is_active' => false,
            'status' => 'disabled',
            'is_published' => false
        ]);
        return $note;
    }

    /**
     * Active une note.
     */
    public function enableNote(ServiceNote $note): ServiceNote
    {
        $note->update([
            'is_active' => true,
            'status' => 'enabled',
            'is_published' => false
        ]);
        return $note;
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
    public function addParticipants(ServiceNote $note, array $employeeUuids): ServiceNote
    {
        $existingEmployeeIds = $note->recipients()->pluck('employee_id')->toArray();
        $employeeIds = $this->findEmployeeIds($employeeUuids); // Convertit UUIDs en IDs
        $newEmployeeIds = array_diff($employeeIds, $existingEmployeeIds);

        if (!empty($newEmployeeIds)) {
            $note->recipients()->attach($newEmployeeIds, ['created_at' => now(), 'updated_at' => now()]);
        }

        return $note->load('recipients');
    }


    /**
     * Supprime un ou plusieurs participants d'une note.
     *
     * @param ServiceNote $note La note concernée.
     * @param array $participantUuids Les UUIDs des participants à supprimer.
     * @return ServiceNote La note mise à jour sans les participants supprimés.
     * @throws Exception Si aucun participant n'est trouvé.
     */
    public function removeParticipants(ServiceNote $note, array $participantUuids): ServiceNote
    {
        $participantIds = $this->findEmployeeIds($participantUuids);
        $existingParticipants = $note->recipients()->whereIn('employee_id', $participantIds)->pluck('employee_id')->toArray();

        if (empty($existingParticipants)) {
            throw new Exception('Aucun participant trouvé pour suppression.');
        }

        $note->recipients()->detach($existingParticipants);
        return $note->load('recipients');
    }

    /**
     * Synchronise les destinataires d'une note (ajout et suppression).
     *
     * @param ServiceNote $note La note concernée.
     * @param array $employeeUuids Les UUIDs des employés à ajouter.
     * @param array $employeeUuidsToRemove Les UUIDs des employés à supprimer.
     * @return void
     */
    protected function syncParticipants(ServiceNote $note, array $employeeUuids, array $employeeUuidsToRemove): void
    {
        $existingEmployeeIds = $note->recipients()->pluck('employee_id')->toArray();
        $employeeIds = $this->findEmployeeIds($employeeUuids);
        $employeeIdsToRemove = $this->findEmployeeIds($employeeUuidsToRemove);

        // Calcul des nouveaux IDs à ajouter
        $newEmployeeIds = array_diff($employeeIds, $existingEmployeeIds);
        if (!empty($newEmployeeIds)) {
            $note->recipients()->attach($newEmployeeIds, ['created_at' => now(), 'updated_at' => now()]);
        }
        // Calcul des IDs à supprimer
        $idsToRemove = array_intersect($employeeIdsToRemove, $existingEmployeeIds);
        if (!empty($idsToRemove)) {
            $note->recipients()->detach($idsToRemove);
        }
    }
}
