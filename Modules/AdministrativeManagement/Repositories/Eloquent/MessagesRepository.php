<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Support\Str;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Repositories\Contracts\MessageInterface;

class MessagesRepository implements MessageInterface
{

    public function getAll(array $filters = [])
    {
        $query = Message::with(['attachments', 'sender', 'discussion']);

        if (isset($filters['discussion_id'])) {
            $query->where('discussion_id', $filters['discussion_id']);
        }

        return $query->orderBy('sent_at', 'desc')->paginate(10);
    }


    /**
     * Créer un nouveau message
     */
     public function create(array $data)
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
    public function findByUuid(string $uuid)
    {
        return Message::with(['attachments', 'sender', 'discussion'])->where('uuid', $uuid)->first();
    }

    /**
     * Mettre à jour un message
     */
    public function update(string $uuid, array $data)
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
    public function delete(string $uuid)
    {
        $message = $this->findByUuid($uuid);
        if ($message) {
            $message->delete();
            return true;
        }
        return false;
    }

    /**
     * Ajouter des pièces jointes à un message
     */
    public function attachFiles(int $messageId, array $filePaths)
    {
        foreach ($filePaths as $path) {
            MessageAttachment::create([
                'uuid' => Str::uuid(),
                'message_id' => $messageId,
                'file_path' => $path,
            ]);
        }
    }


    public function markAsRead(string $uuid)
    {
        $message = $this->findByUuid($uuid);
        if ($message) {
            $message->update([
                'read' => true,
                'read_at' => now()
                ]);
            return $message;
        }
        return $message;
    }

    public function getUnreadMessages(string $discussionUuid)
    {
        return Message::where('discussion_id', $discussionUuid)
            ->where('read', false)
            ->orderBy('sent_at', 'desc')
            ->get();
    }





}
