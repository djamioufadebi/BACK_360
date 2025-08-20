<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\DiscussionRepository;

class DiscussionService
{

    protected DiscussionRepository $repository;

    public function __construct(DiscussionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllDiscussions(Request $request): AnonymousResourceCollection
    {
        try {
            return $this->repository->getAll($request);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des discussions: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les discussions.');
        }
    }

    public function findByUuid(string $uuid)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération de la discussion: ' . $e->getMessage());
            throw new Exception('Discussion non trouvée.');
        }
    }

    public function createDiscussion(array $data)
    {
        try {
            $discussion = $this->repository->create($data);
            Log::debug('Created discussion', ['uuid' => $discussion->uuid, 'data' => $data]);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($discussion->uuid, $data['employee_uuids']);
            }
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la création de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de créer la discussion.');
        }
    }

    public function updateDiscussion(string $uuid, array $data)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($discussion->uuid, $data['employee_uuids']);
            }
            $discussion->update(['title' => $data['title'] ?? $discussion->title]);
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de mettre à jour la discussion.');
        }
    }

    public function sendMessage(string $discussionUuid, array $data)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $data['sender_id'] = auth()->id();
            $message = $this->repository->createMessage($discussionUuid, $data);
            if (isset($data['attachments'])) {
                $this->repository->attachFiles($message->id, $data['attachments']);
            }
            return $message->load('attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'envoi du message: ' . $e->getMessage());
            throw new Exception('Impossible d\'envoyer le message.');
        }
    }

    public function updateMessage(string $uuid, array $data)
    {
        try {
            $message = $this->repository->findMessageByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
            }
            $updatedMessage = $this->repository->updateMessage($uuid, $data);
            if (isset($data['attachments'])) {
                $this->repository->attachFiles($updatedMessage->id, $data['attachments']);
            }
            return $updatedMessage->load('attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour du message: ' . $e->getMessage());
            throw new Exception('Impossible de mettre à jour le message.');
        }
    }

    public function deleteMessage(string $discussionUuid, string $messageUuid)
    {
        try {
            $message = $this->repository->findMessageByUuid($messageUuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
            }
            $message->delete();
            return $message;
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du message: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le message.');
        }
    }


    public function deleteDiscussion(string $uuid)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $discussion->delete();
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer la discussion.');
        }
    }

    public function getMessages(string $discussionUuid, int $perPage)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->messages()->paginate($perPage);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des messages: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les messages.');
        }
    }

    public function getMessage(string $discussionUuid, string $messageUuid)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $message = $discussion->messages()->find($messageUuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            return $message->load('attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération du message: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer le message.');
        }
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

    public function addParticipants(string $discussionUuid, array $employeeUuids)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $employeeIds = $this->findEmployeeIds($employeeUuids); // Converte les UUIDs en IDs
            $discussion->employees()->syncWithoutDetaching($employeeIds);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            throw new Exception('Impossible d\'ajouter les participants.');
        }
    }
    /*public function addParticipants(string $discussionUuid, array $employeeUuids)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            //utiliser les ids des employés ici
            $employeeIds = $this->findEmployeeIds($employeeUuids);
            $discussion->employees()->syncWithoutDetaching($employeeIds);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            throw new Exception('Impossible d\'ajouter les participants.');
        }
    }*/

    public function removeParticipant(string $discussionUuid, array $employeeUuids)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            //utiliser les ids des employés ici
            $employeeIds = $this->findEmployeeIds($employeeUuids);
            $discussion->employees()->detach($employeeIds);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du participant: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le participant.');
        }
    }

    public function searchMessages(string $discussionUuid, string $query)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->messages()
                ->where('content', 'like', "%{$query}%")
                ->get();
        } catch (Exception $e) {
            Log::error('Erreur lors de la recherche des messages: ' . $e->getMessage());
            throw new Exception('Impossible de rechercher les messages.');
        }
    }

    public function archiveDiscussion(string $uuid)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $discussion->update(['is_archived' => true, 'archived_at' => now()]);
            return $discussion;
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'archivage de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible d\'archiver la discussion.');
        }
    }
}
