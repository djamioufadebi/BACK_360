<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Transformers\Message\MessageResource;
use Modules\AdministrativeManagement\Repositories\Eloquent\MessagesRepository;

class MessagesService
{
    protected MessagesRepository $repository;

    public function __construct(MessagesRepository $repository)
    {
        $this->repository = $repository;
    }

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
        $message = $this->repository->create($data);

        if (isset($data['attachments']) && is_array($data['attachments'])) {
            $this->repository->attachFiles($message, $data['attachments']);
        }
        return $message->load('sender', 'attachments');
    }

    /**
     * Mettre à jour un message
     */
    public function updateMessage(Message $message, array $data): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }

        $this->repository->update($message, $data);

        // Gestion des nouveaux fichiers joints
        if (isset($data['attachments']) && is_array($data['attachments'])) {
            $this->handleFileUploads($message, $data['attachments'], true);
        }

        return $message->load('sender', 'attachments');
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
        if (!$message) {
            throw new Exception('Message non trouvé ou déjà lu.');
        }
        return $message->load('sender');
    }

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
    protected function handleFileUploads(Message $message, array $files, bool $isUpdate = false): void
    {
        if ($isUpdate) {
            $this->deleteAssociatedFiles($message); // Supprimer les anciens fichiers
        }

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $filePath = $this->uploadFile($file, 'messages/attachments');
                $this->repository->attachFiles($message, [$filePath]);
            }
        }
    }

    /**
     * Upload un fichier
     */
    protected function uploadFile(UploadedFile $file, string $directory): string
    {
        $fileName = time() . '_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = Storage::disk('public')->put($directory . '/' . $fileName, file_get_contents($file));
        return $path ? "/storage/{$path}" : '';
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
