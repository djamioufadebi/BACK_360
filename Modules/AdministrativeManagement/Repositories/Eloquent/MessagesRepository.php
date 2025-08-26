<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Support\Str;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;
use Modules\AdministrativeManagement\Repositories\Contracts\MessageInterface;

class MessagesRepository implements MessageInterface
{

    public function all(array $filters = []) : AnonymousResourceCollection
    {
        $query = Message::with(['attachments', 'sender', 'discussion']);

        if (isset($filters['discussion_id'])) {
            $query->where('discussion_id', $filters['discussion_id']);
        }

        return MessagesResource::collection($query->orderBy('sent_at', 'desc')->paginate(10));
    }


    /**
     * Créer un nouveau message
     */
     public function create(array $data) : Message
    {
        return Message::create([
            'uuid' => Str::uuid(),
            'discussion_id' => $data['discussion_id'],
            'sender_id' => $data['sender_id'],
            'content' => $data['content'],
            'read' => false,
            'read_at' => null,
        ]);
    }

    /**
     * Récupérer un message par son UUID
     */
    public function findByUuid($uuid) : Message
    {
        return Message::with(['attachments', 'sender', 'discussion'])->where('uuid', $uuid)->first();
    }

    /**
     * Mettre à jour un message
     */
    public function update($uuid, array $data) : ?Message
    {
        $message = $this->findByUuid($uuid);
        if ($message) {
            $message->update(['content' => $data['content'] ?? $message->content]);
            return $message;
        }
        return null;
    }

    /**
     * Supprimer un message
     */
    public function delete(Message $message) : bool
    {
        if ($message) {
            $message->delete();
            return true;
        }
        return false;
    }

    /**
     * Ajouter des pièces jointes à un message
     */
    public function attachFiles(Message $message, array $filePaths)
    {
        foreach ($filePaths as $path) {
            MessageAttachment::create([
                'uuid' => Str::uuid(),
                'message_id' => $message->id,
                'file_path' => $path,
            ]);
        }
    }


    public function markAsRead(Message $message)
    {
        if ($message) {
            $message->update([
                'read' => true,
                'read_at' => now()
                ]);
            return $message;
        }
        return $message;
    }

    public function getUnreadMessages(Discussion $discussion)
    {
        return Message::where('discussion_id', $discussion->id)
            ->where('read', false)
            ->orderBy('sent_at', 'desc')
            ->get();
    }





}
