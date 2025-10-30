<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Events\MessageSent;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Transformers\Message\MessageResource;
use Modules\AdministrativeManagement\Repositories\Eloquent\MessagesRepository;

class MessagesService
{


    public function __construct(protected MessagesRepository $repository, protected DiscussionService $discussionService) {}


    /**
     * Vérifie si l'utilisateur authentifié est autorisé à accéder à la discussion.
     * Réutilise la logique de DiscussionService pour rester DRY.
     *
     * @param Discussion $discussion
     * @throws AuthorizationException Si l'utilisateur n'est pas participant
     * @return void
     */
    protected function authorizeDiscussionAccess(Discussion $discussion): void
    {
        $this->discussionService->authorizeDiscussionAccess($discussion);
    }

    /**
     * Récupère l'employé lié au créateur de la discussion.
     *
     * @return ?Employee
     */
    protected function getEmployeeByUser(): ?Employee
    {
        $user = auth()->user();
        $employee = $user->target;

        if (is_null($employee)) {
            return null;
        }

        return $employee;
    }

    /**
     * Récupérer tous les messages d'une discussion
     */
    public function getAllMessagesForDiscussion(Discussion $discussion, Request $request)
    {
        $this->authorizeDiscussionAccess($discussion);
        $messages = $this->repository->allForDiscussion($discussion, $request);
        return MessageResource::collection($messages);
    }

    public function findByUuid(string $uuid): Message
    {
        $message = $this->repository->findByUuid($uuid);
        if (!$message) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        return $message;
    }


    // public function sendMessage(Discussion $discussion, array $data): Message
    // {
    //     $this->authorizeDiscussionAccess($discussion);
    //     $data['discussion_id'] = $discussion->id;
    //     $data['sender_id'] = auth()->id();
    //     $data['sent_at'] = now();

    //     return DB::transaction(function () use ($data) {
    //         $message = $this->repository->create($data);
    //         return $message->load('sender', 'attachments');
    //     });
    // }


    public function sendMessage(Discussion $discussion, array $data): Message
    {
        $this->authorizeDiscussionAccess($discussion);

        $data['discussion_id'] = $discussion->id;
        $data['sender_id']     = auth()->id();
        $data['sent_at']       = now();

        return DB::transaction(function () use ($discussion, $data) {
            $message = $this->repository->create($data)->load('sender', 'attachments');

            // Diffuse à tous les autres membres connectés à la discussion
            broadcast(new MessageSent($discussion, $message))->toOthers();

            return $message;
        });
    }

    /**
     * Mettre à jour un message
     */
    public function updateMessage(Message $message, array $data): Message
    {
        $this->authorizeDiscussionAccess($message->discussion);
        return DB::transaction(function () use ($message, $data) {
            $this->repository->update($message, $data);

            return $message->load('sender', 'attachments');
        });
    }

    /**
     * Supprimer un message
     */
    public function deleteMessage(Message $message): bool
    {
        $this->authorizeDiscussionAccess($message->discussion);
        return $this->repository->delete($message);
    }

    /**
     * Marquer un message comme lu
     */
    public function markMessageAsRead(Message $message): Message
    {
        $this->authorizeDiscussionAccess($message->discussion);
        $message = $this->repository->markAsRead($message);

        return $message->load('sender');
    }

    /**
     * Obtenir tous les messages non lus d'une discussion
     */
    public function getUnreadMessages(Discussion $discussion): Collection
    {
        $this->authorizeDiscussionAccess($discussion);
        $unreadMessages = $this->repository->getUnreadMessages($discussion);
        return $unreadMessages;
    }

    /**
     * Désactiver ou activer un message
     */
    public function disableMessage(Message $message): Message
    {
        $this->authorizeDiscussionAccess($message->discussion);
        if ($message->status === 'disabled') {
            $message->update(['status' => 'enabled', 'is_active' => true]);
            return $message;
        }
        $message->update(['status' => 'disabled', 'is_active' => false]);
        return $message;
    }
}
