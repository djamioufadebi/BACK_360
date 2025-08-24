<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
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
    public function getAllMessages($request)
    {
        $messages = $this->repository->all($request);
        return MessagesResource::collection($messages);
    }


    /**
     * Récupérer un message par son UUID
     */
    public function findByUuid($uuid): Message
    {

        $message = $this->repository->findByUuid($uuid);
        if (!$message) {
            throw new Exception('Message non trouvé.');
        }
        return $message;
    }

    /**
     * Mettre à jour un message
     */
    public function updateMessage(Message $message, array $data): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }
        $updatedMessage = $this->repository->update($message->uuid, $data);
        return $updatedMessage;
    }

    /**
     * Supprimer un message
     */
    public function deleteMessage(Message $message): bool
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
        }
        if ($this->repository->delete($message->uuid)) {
            return true;
        }
        throw new Exception('Impossible de supprimer le message.');
    }


    public function markMessageAsRead(Message $message): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à marquer ce message comme lu.');
        }
        $message = $this->repository->markAsRead($message->uuid);
        if (!$message) {
            throw new Exception('Message non trouvé ou déjà lu.');
        }
        return $message;
    }

    public function getUnreadMessages(Discussion $discussion): Collection
    {
        $unreadMessages = $this->repository->getUnreadMessages($discussion->uuid);
        return $unreadMessages;
    }

    public function disableMessage(Message $message): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à désactiver ce message.');
        }
        $message->update([
            'status' => 'disabled',
            'is_active' => false
        ]);
        return $message;
    }


    public function enableMessage(Message $message): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à activer ce message.');
        }
        $message->update([
            'status' => 'enabled',
            'is_active' => true
        ]);
        return $message;
    }
}
