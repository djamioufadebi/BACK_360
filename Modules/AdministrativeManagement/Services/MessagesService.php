<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Transformers\Message\MessageResource;
use Modules\AdministrativeManagement\Repositories\Eloquent\MessagesRepository;

class MessagesService
{
    

    public function __construct(protected MessagesRepository $repository) { }

    /**
     * Récupérer tous les messages d'une discussion
     */
    public function getAllMessagesForDiscussion(Discussion $discussion, Request $request)
    {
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

    /**
     * Envoyer un message
     */
    public function sendMessage(Discussion $discussion, array $data): Message
    {
        $data['discussion_id'] = $discussion->id;
        $data['sender_id'] = auth()->id();
        $data['sent_at'] = now();

        return DB::transaction(function () use ($data) {

            $message = $this->repository->create($data);

            if (!empty($data['attachments'])) {
                Log::info('est ici' );
                Log::info(is_array($data['attachments']));
                //Log::info($data['attachments']);
                $fileDetails = $this->handleFileUploads($message, $data['attachments']);
                $this->repository->attachFiles($message, $fileDetails);
            }

            return $message->load('sender', 'attachments');
        });
    }

    /**
     * Mettre à jour un message
     */
    public function updateMessage(Message $message, array $data): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }

        return DB::transaction(function () use ($message, $data) {
            $this->repository->update($message, $data);

            if (isset($data['attachments']) && is_array($data['attachments'])) {
                $this->deleteAssociatedFiles($message); 
                $fileDetails = $this->handleFileUploads($message, $data['attachments'], true);
                $this->repository->attachFiles($message, $fileDetails);
            }

            return $message->load('sender', 'attachments');
        });
    }

    /**
     * Supprimer un message
     */
    public function deleteMessage(Message $message): bool
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
        }

        // Supprimer les fichiers joints avant suppression
        $this->deleteAssociatedFiles($message);

        if ($this->repository->delete($message)) {
            return true;
        }
        throw new Exception('Impossible de supprimer le message.');
    }

    /**
     * Marquer un message comme lu
     */
    public function markMessageAsRead(Message $message): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à marquer ce message comme lu.');
        }
        
        $message = $this->repository->markAsRead($message);
    
        return $message->load('sender');
    }

    /**
     * Obtenir tous les messages non lus d'une discussion
     */
    public function getUnreadMessages(Discussion $discussion): Collection
    {
        $unreadMessages = $this->repository->getUnreadMessages($discussion);
        return $unreadMessages;
    }

    /**
     * Désactiver ou activer un message
     */
    public function disableMessage(Message $message): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à désactiver ce message.');
        }
        if ($message->status === 'disabled') {
            $message->update(['status' => 'enabled', 'is_active' => true]);
            return $message;
        }
        $message->update(['status' => 'disabled', 'is_active' => false]);
        return $message;
    }

    /**
     * Gérer les fichiers joints
     */
    /**
     * Gérer les fichiers joints et retourner les détails
     */
    protected function handleFileUploads(Message $message, array $files, bool $isUpdate = false): array
    {
        $fileDetails = [];

        dd($files);

        if ($isUpdate) {
            $this->deleteAssociatedFiles($message); 
        }

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $fileData = $this->uploadFile($file, 'messages/attachments');
                $fileDetails[] = $fileData;
            }
        }

        return $fileDetails;
    }
  

  
    /**
     * Upload un fichier avec métadonnées
     */
    protected function uploadFile(UploadedFile $file, string $directory): array
    {
        $originalName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $fileName = "{$originalName}_{Str::uuid()}.{$extension}";
        $fullPath = "{$directory}/{$fileName}";

        $storedPath = Storage::disk('public')->put($fullPath, $file->getContent());
        if (!$storedPath) {
            throw new Exception('Échec du stockage du fichier.');
        }

        return [
                'file_path' => "/storage/{$storedPath}",
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize() / 1024, 
                'mime_type' => $file->getMimeType(),
            ];
    }

    /**
     * Supprimer les fichiers joints associés à un message
     */
    protected function deleteAssociatedFiles(Message $message): void
    {
        foreach ($message->attachments as $attachment) {
            if ($attachment->file_path && Storage::disk('public')->exists(substr($attachment->file_path, 8))) {
                Storage::disk('public')->delete(substr($attachment->file_path, 8));
                $attachment->delete();
            }
        }
    }

}
