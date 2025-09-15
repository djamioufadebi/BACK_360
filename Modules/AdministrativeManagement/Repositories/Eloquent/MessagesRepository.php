<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Modules\FileManagement\Services\DocumentService;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Transformers\Message\MessageResource;
use Modules\AdministrativeManagement\Repositories\Contracts\MessageInterface;

class MessagesRepository implements MessageInterface
{

    public function __construct(protected DocumentService $document_service) {}
    
    public function allForDiscussion(Discussion $discussion, Request $request): AnonymousResourceCollection
    {
        $query = Message::with(['attachments', 'sender', 'discussion'])
            ->where('discussion_id', $discussion->id)
            ->orderBy('sent_at', 'desc');

        return MessageResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function searchMessages(Discussion $discussion, string $query): Collection
    {
        return Message::with(['sender'])
            ->where('discussion_id', $discussion->id)
            ->where('content', 'like', "%{$query}%")
            ->orderBy('sent_at', 'desc')
            ->get();
    }


    /**
     * Créer un nouveau message
     */
    public function create(array $data) : Message
    {
        //plusieurs fichiers "attachments" possibles
        return DB::transaction(function () use ($data) {
            $message = Message::create($data);
            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {
                    $this->document_service->createDocument($message, $attachment, 'messages_attachments');
                }
            }
            return $message;
        });
    }

    /**
     * Récupérer un message par son UUID
     */
    public function findByUuid($uuid) : Message
    {
        $message = Message::with(['attachments', 'sender', 'discussion'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        return $message;
    }

    /**
     * Supprimer un message
     */
    public function findById($id) : Message
    {
        $message = Message::findOrFail($id);
        return $message;
    }

    /**
     * Mettre à jour un message
     */
    public function update(Message $message, array $data) : Message
    {
        $message->update(['content' => $data['content'] ?? $message->content]);
        return $message;
    }

    /**
     * Supprimer un message
     */
    public function delete(Message $message) : bool
    {
        $message->delete();
        return true;
    }

    public function attachFiles(Message $message, array $fileDetails): void
    {
        foreach ($fileDetails as $details) {
            MessageAttachment::create([
                'message_id' => $message->id,
                'file_path' => $details['file_path'],
                'file_name' => $details['file_name']
            ]);
        }
    }


    public function markAsRead(Message $message) : Message
    {
        if(!$message->read) {

            $message->update([
                'read' => true,
                'read_at' => now()
            ]);
        } else {
            $message->update([
                'read' => false,
                'read_at' => null
            ]);
        }
        return $message->load('sender');
    }

    public function getUnreadMessages(Discussion $discussion)
    {
        return Message::where('discussion_id', $discussion->id)
            ->where('read', false)
            ->orderBy('sent_at', 'desc')
            ->get();
    }





}
