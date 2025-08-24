<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AccessManagement\Services\FileService;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\DiscussionRepository;

class DiscussionService
{

    public function __construct(protected DiscussionRepository $repository, protected FileService $fileService) {}


    public function getAllDiscussions(Request $request): AnonymousResourceCollection
    {
        try {
            return $this->repository->all($request);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des discussions: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les discussions.');
        }
    }

    public function findByUuid($uuid): Discussion
    {
        $discussion = $this->repository->findByUuid($uuid);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        return $discussion->load('employees', 'messages.attachments');
    }


    public function findById($id): Discussion
    {
        $discussion = $this->repository->findById($id);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        return $discussion->load('employees', 'messages.attachments');
    }


    public function createDiscussion(array $data): Discussion
    {
        $discussion = $this->repository->create($data);
        if (isset($data['employees']) && !empty($data['employees'])) {
            $this->addParticipants($discussion, $data['employees']);
        }
        return $discussion->fresh('employees', 'messages.attachments');
    }


    public function updateDiscussion(Discussion $discussion, array $data): Discussion
    {
        $discussion->update($data);
        if (isset($data['employees'])) {
            $discussion->employees()->sync($data['employees']);
        }
        return $discussion->fresh('employees', 'messages.attachments');
    }


    public function sendMessage(Discussion $discussion, array $data): Message
    {

        $data['sender_id'] = auth()->id();
        $message = $this->repository->createMessage($discussion->uuid, [
            'sender_id' => $data['sender_id'],
            'content' => $data['content'],
        ]);

        // Gestion des fichiers joints
        if (isset($data['attachments']) && is_array($data['attachments'])) {
            $this->handleAttachments($message->id, $data['attachments']);
        }

        return $message->load('attachments');
    }


    protected function handleAttachments($messageId, array $attachments)
    {
        foreach ($attachments as $attachment) {
            if ($attachment instanceof UploadedFile) {
                $fileName = time() . '_' . uniqid() . '.' . $attachment->getClientOriginalExtension();
                $path = $attachment->storeAs('messages/attachments', $fileName, 'public');
                $this->repository->attachFile($messageId, '/storage/' . $path, $fileName);
            }
        }
    }


    public function updateMessage(Message $message, array $data): Message
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }

        // Préparer les données de mise à jour
        $updateData = array_filter($data, function ($key) {
            return $key === 'content'; // Se limiter au contenu pour l'instant
        }, ARRAY_FILTER_USE_KEY);

        if (!empty($updateData)) {
            $message->update($updateData);
        }

        // Gestion des fichiers joints
        if (isset($data['attachments']) && is_array($data['attachments'])) {
            $this->handleMessageAttachments($message->id, $data['attachments'], $message->attachments);
        }
        return $message->load('attachments');
    }


    protected function handleMessageAttachments(Message $message, array $newAttachments, $existingAttachments)
    {
        $existingPaths = $existingAttachments->pluck('file_path')->toArray();

        // Supprimer les attachments existants non inclus dans les nouveaux
        foreach ($existingAttachments as $attachment) {
            if (!in_array($attachment->file_path, array_column($newAttachments, 'file_path') ?? [])) {
                $this->deleteFileIfExists($attachment->file_path);
                $attachment->delete();
            }
        }

        // Ajouter ou mettre à jour les nouveaux attachments
        foreach ($newAttachments as $attachment) {
            if ($attachment instanceof UploadedFile) {
                $fileName = time() . '_' . uniqid() . '.' . $attachment->getClientOriginalExtension();
                $path = $attachment->storeAs('messages/attachments', $fileName, 'public');
                $fullPath = '/storage/' . $path;
                $this->repository->attachFile($message->id, $fullPath, $fileName);
            }
        }
    }


    protected function deleteFileIfExists($filePath)
    {
        if ($filePath && Storage::disk('public')->exists(str_replace('/storage/', '', $filePath))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $filePath));
        }
    }

    public function deleteMessage(Message $message): bool
    {

        if (!$message) {
            throw new Exception('Message non trouvé.');
        }

        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
        }

        DB::beginTransaction();

        // Supprimer les fichiers joints
        foreach ($message->attachments as $attachment) {
            $this->deleteFileIfExists($attachment->file_path);
            $attachment->delete();
        }

        $message->delete();

        DB::commit();

        return true;
    }


    public function deleteDiscussion(Discussion $discussion): bool
    {
        // Supprimer les messages associés (cascade aux attachments)
        foreach ($discussion->messages as $message) {
            foreach ($message->attachments as $attachment) {
                //sans FileService
                Storage::disk('public')->delete(str_replace('/storage/', '', $attachment->file_path));
                //commenter avec fileservice
                //$this->fileService->deleteFile($attachment->file_path);
                $attachment->delete(); // Supprime l'enregistrement
            }
            $message->delete(); // Supprime le message
        }

        // Détacher les employés (relation pivot)
        $discussion->employees()->detach();

        // Supprimer la discussion
        $discussion->delete();

        DB::commit();

        return true;
    }

    public function getMessages(Discussion $discussion, int $perPage)
    {
        return $discussion->messages()->paginate($perPage);
    }

    public function getMessage(Discussion $discussion, Message $message)
    {

        $discussion = $this->repository->findByUuid($discussion->uuid);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        $message = $discussion->messages()->find($message->uuid);
        return $message->load('attachments');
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

    public function addParticipants(Discussion $discussion, array $employees)
    {
        $discussion->employees()->syncWithoutDetaching($employees);
        return $discussion->load('employees');
    }

    public function removeParticipant(Discussion $discussion, array $employees)
    {
        $discussion->employees()->detach($employees);
        return $discussion->load('employees');
    }

    public function searchMessages(Discussion $discussion, string $query): Collection
    {
        return $discussion->messages()
            ->where('content', 'like', "%{$query}%")
            ->get();
    }

    public function archiveDiscussion(Discussion $discussion): Discussion
    {
        $discussion->update(['is_archived' => true, 'archived_at' => now()]);
        return $discussion;
    }
}
