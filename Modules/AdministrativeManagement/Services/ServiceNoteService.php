<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\ServiceNoteRepository;


class ServiceNoteService
{
    protected ServiceNoteRepository $repository;

    public function __construct(ServiceNoteRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        return $this->repository->getAllNotes($request);
    }

    public function createNote(array $data)
    {
        try {
            $data['created_by'] = auth()->id(); // Ajout automatique du créateur
            $note = $this->repository->createNote($data);

            // Gestion des destinataires selon audience_type
            if ( isset($data['employee_ids']) && !empty($data['employee_ids'])) {
                $this->addParticipants($note, $data['employee_ids']);
            } else  {
                $allEmployees = Employee::pluck('id')->toArray();
                $this->addParticipants($note, $allEmployees);
            }

            return $note->load('recipients');
        } catch (Exception $e) {
            Log::error('Erreur lors de la création de la note de service: ' . $e->getMessage());
            throw $e;
        }
    }

    public function findNoteByUuid($uuid)
    {
        return $this->repository->findNoteByUuid($uuid);
    }

    public function updateNote($uuid, array $data)
    {
        try {
            $note = $this->findNoteByUuid($uuid);
            if ( isset($data['employee_ids']) && !empty($data['employee_ids'])) {
                $this->addParticipants($note, $data['employee_ids']);
            }
            else {
                $allEmployees = Employee::pluck('id')->toArray();
                $note->recipients()->sync($allEmployees);
            }

            if (isset($data['employee_ids_to_remove']) && !empty($data['employee_ids_to_remove'])) {
                $this->removeParticipants($note, $data['employee_ids_to_remove']);
            }

            $note->update($data);
            return $note->load('recipients');
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour de la note de service: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->recipients()->detach();
        $note->delete();
    }

    public function publishNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update([
            'published_at' => now(),
            'status' => 'published',
            'is_published' => true
        ]);
        return $note;
    }

    public function disableNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update(['is_active' => false]);
        return $note;
    }

    public function enableNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update(['is_active' => true]);
        return $note;
    }

    /**
     * Vérifie et désactive les notes expirées.
     */
    public function checkExpiredNotes()
    {
        try {
            $expiredNotes = ServiceNote::where('is_published', true)
                ->where('is_active', true)
                ->whereNotNull('expiration_date')
                ->where('expiration_date', '<', now())
                ->get();

            foreach ($expiredNotes as $note) {
                $note->update([
                    'is_active' => false,
                    'status' => 'expired',
                    'is_published' => false
                ]);
                Log::info('Note expirée désactivée', ['uuid' => $note->uuid, 'expiration_date' => $note->expiration_date]);
            }

            return count($expiredNotes);
        } catch (Exception $e) {
            Log::error('Erreur lors de la vérification des notes expirées: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Désactive automatiquement les notes dont la date d'expiration est dépassée.
     */
    public function disableExpiredNotes()
    {
        try {
            $expiredNotes = ServiceNote::where('is_published', true)
                ->where('is_active', true)
                ->whereNotNull('expiration_date')
                ->where('expiration_date', '<', now())
                ->get();

            foreach ($expiredNotes as $note) {
                $note->update([
                    'is_active' => false,
                    'status' => 'expired',
                    'updated_at' => now()
                ]);
                Log::info('Note expirée désactivée automatiquement', ['uuid' => $note->uuid, 'expiration_date' => $note->expiration_date]);
            }

            return count($expiredNotes);
        } catch (Exception $e) {
            Log::error('Erreur lors de la désactivation des notes expirées: ' . $e->getMessage());
            throw $e;
        }
    }

    public function addParticipants(ServiceNote $note, array $employeeIds)
    {
        try {
            $existingEmployeeIds = $note->recipients()->pluck('employee_id')->toArray();
            $newEmployeeIds = array_diff($employeeIds, $existingEmployeeIds);

            if (!empty($newEmployeeIds)) {
                // Utilisation de attach pour lier les employés existants
                $note->recipients()->attach($newEmployeeIds);
            }

            return $note->load('recipients');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            throw new Exception('Impossible d\'ajouter les participants.');
        }
    }

    public function removeParticipants(ServiceNote $note, array $participantIds)
    {
        $existingParticipants = $note->recipients()->whereIn('employee_id', $participantIds)->pluck('employee_id');
        if ($existingParticipants->isNotEmpty()) {
            $note->recipients()->detach($existingParticipants);
            return $note->load('recipients');
        }
        throw new Exception('Participant non trouvé.');
    }

}
