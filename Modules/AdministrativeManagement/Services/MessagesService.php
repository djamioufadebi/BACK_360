<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;
use Modules\AdministrativeManagement\Repositories\Eloquent\MessagesRepository;

class MessagesService
{
    protected MessagesRepository $repository;

    public function __construct(MessagesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Récupérer tous les messages
     */
    public function getAllMessages(array $filters = [])
    {
        try {
            $messages = $this->repository->getAll($filters);
            return MessagesResource::collection($messages);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des messages: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les messages.');
        }
    }


    /**
     * Récupérer un message par son UUID
     */
    public function findByUuid(string $uuid)
    {
        try {
            $message = $this->repository->findByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            return new MessagesResource($message);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de récupérer le message.');
        }
    }

    /**
     * Mettre à jour un message
     */
    public function updateMessage(string $uuid, array $data)
    {
        try {
            $message = $this->repository->findByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
            }
            $updatedMessage = $this->repository->update($uuid, $data);
            return new MessagesResource($updatedMessage);
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de mettre à jour le message.');
        }
    }

    /**
     * Supprimer un message
     */
    public function deleteMessage(string $uuid)
    {
        try {
            $message = $this->repository->findByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
            }
            if ($this->repository->delete($uuid)) {
                return true;
            }
            throw new Exception('Impossible de supprimer le message.');
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le message.');
        }
    }


    public function markMessageAsRead(string $uuid)
    {
        try {
            $message = $this->repository->markAsRead($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé ou déjà lu.');
            }
            return new MessagesResource($message);
        } catch (Exception $e) {
            Log::error('Erreur lors de la marque comme lu du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de marquer comme lu.');
        }
    }

    public function getUnreadMessages(string $discussionUuid)
    {
        try {
            $unreadMessages = $this->repository->getUnreadMessages($discussionUuid);
            return $unreadMessages;
        } catch (Exception $e) {
            $unreadMessages = $this->repository->getUnreadMessages($discussionUuid);
            return $unreadMessages;
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des messages non lus: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les messages non lus.');
        }
    }

    public function disableMessage(string $uuid)
    {
        try {
            $message = $this->repository->findByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à désactiver ce message.');
            }
            $message->update([
                'status' => 'disabled',
                'is_active' => false
            ]);
            return new MessagesResource($message);
        } catch (Exception $e) {
            Log::error('Erreur lors de la désactivation du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de désactiver le message.');
        }
    }


    public function enableMessage(string $uuid)
    {
        try {
            $message = $this->repository->findByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à activer ce message.');
            }
            $message->update([
                'status' => 'enabled',
                'is_active' => true
            ]);
            return new MessagesResource($message);
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'activation du message ' . $uuid . ': ' . $e->getMessage());
            throw new Exception('Impossible d\'activer le message.');
        }
    }

}
