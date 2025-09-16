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
        return DB::transaction(function () use ($data) {
            $message = Message::create($data);
            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {
                    $document = $this->document_service->createDocument($message, $attachment, 'messages_attachments');
                  // associer le document à la table MessageAttachment
                  MessageAttachment::create([
                    'message_id' => $message->id,
                    'file_path' => $document->document_path,
                    'file_name' => $document->document_title
                    ]);
                }
            }
            return $message;
        });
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
        return DB::transaction(function () use ($message, $data) {
            // Mise à jour des données de la note de service
            $message->update($data);

            // Gestion du document
            $existingDocument = $message->document()->first();
            
            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {    
                    $document = $this->document_service->updateDocument(
                        $existingDocument,  
                        $message,      
                        $attachment,  
                        'messages_attachments'  
                    );
                    MessageAttachment::create([
                        'message_id' => $message->id,
                        'file_path' => $document->document_path,
                        'file_name' => $document->document_title
                    ]);
                }
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'messages_attachments');
                MessageAttachment::where('message_id', $message->id)->delete(); 
            }

            return $message;
        });
    }

    /**
     * Supprimer un message
     */
    public function delete(Message $message): bool
    {
        return DB::transaction(function () use ($message) {
            // Supprimer les pièces jointes (MessageAttachment) d'abord
            $attachments = MessageAttachment::where('message_id', $message->id)->get();
            foreach ($attachments as $attachment) {
                $document = $attachment->document()->first();
                if ($document) {
                    $this->document_service->deleteDocument($document, 'messages_attachments');
                }
                $attachment->delete();
            }
            $messageDocument = $message->document()->first();
            if ($messageDocument) {
                $this->document_service->deleteDocument($messageDocument, 'messages_attachments');
            }
            $message->delete();
            return true;
        });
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
