<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Modules\AccessManagement\Services\FileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\DiscussionRepository;

class DiscussionService
{

    protected DiscussionRepository $repository;
    protected FileService $fileService;

    public function __construct(DiscussionRepository $repository, FileService $fileService)
    {
        $this->repository = $repository;
        $this->fileService = $fileService;
    }


    public function getAllDiscussions(Request $request): AnonymousResourceCollection
    {
        try {
            return $this->repository->getAll($request);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des discussions: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les discussions.');
        }
    }


    public function findByUuid(string $uuid)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération de la discussion: ' . $e->getMessage());
            throw new Exception('Discussion non trouvée.');
        }
    }


    public function createDiscussion(array $data)
    {
        try {
            $discussion = $this->repository->create($data);
            Log::debug('Created discussion', ['uuid' => $discussion->uuid, 'data' => $data]);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($discussion->uuid, $data['employee_uuids']);
            }
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la création de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de créer la discussion.');
        }
    }


    public function updateDiscussion(string $uuid, array $data)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addParticipants($discussion->uuid, $data['employee_uuids']);
            }
            $discussion->update(['title' => $data['title'] ?? $discussion->title]);
            return $discussion->load('employees', 'messages.attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de mettre à jour la discussion.');
        }
    }


    public function sendMessage(string $discussionUuid, array $data)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new ModelNotFoundException('Discussion non trouvée.');
            }

            DB::beginTransaction();

            $data['sender_id'] = auth()->id();
            $message = $this->repository->createMessage($discussionUuid, [
                'sender_id' => $data['sender_id'],
                'content' => $data['content'],
            ]);

            // Gestion des fichiers joints
            if (isset($data['attachments']) && is_array($data['attachments'])) {
                $this->handleAttachments($message->id, $data['attachments']);
            }

            DB::commit();

            return $message->load('attachments');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'envoi du message: ' . $e->getMessage());
            throw new Exception('Impossible d\'envoyer le message.');
        }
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


    public function updateMessage(string $uuid, array $data)
    {
        try {
            $message = $this->repository->findMessageByUuid($uuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }

            if ($message->sender_id !== auth()->id()) {
                throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
            }

            DB::beginTransaction();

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

            DB::commit();

            Log::info('Message mis à jour avec succès', ['uuid' => $uuid]);
            return $message->load('attachments');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du message: ' . $e->getMessage());
            throw $e;
        }
    }


    protected function handleMessageAttachments($messageId, array $newAttachments, $existingAttachments)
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
                $this->repository->attachFile($messageId, $fullPath, $fileName);
            }
        }
    }


    protected function deleteFileIfExists($filePath)
    {
        if ($filePath && Storage::disk('public')->exists(str_replace('/storage/', '', $filePath))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $filePath));
        }
    }

    public function deleteMessage(string $discussionUuid, string $messageUuid)
    {
        try {
            $message = $this->repository->findMessageByUuid($messageUuid);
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

            return $message;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression du message: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le message.');
        }
    }


    public function deleteDiscussion(string $uuid)
    {
        try {
            DB::beginTransaction();

            // Récupérer la discussion avec ses relations chargées
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new ModelNotFoundException("Discussion with UUID {$uuid} not found.");
            }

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

            Log::info('Discussion supprimée avec succès', ['uuid' => $uuid]);
            return true; // Retourne un booléen pour indiquer le succès
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            Log::warning('Discussion non trouvée lors de la suppression: ' . $e->getMessage(), ['uuid' => $uuid]);
            throw $e; // Relance l'exception pour une gestion HTTP 404
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression de la discussion: ' . $e->getMessage(), ['uuid' => $uuid]);
            throw new Exception('Impossible de supprimer la discussion en raison d\'une erreur interne.');
        }
    }

    public function getMessages(string $discussionUuid, int $perPage)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->messages()->paginate($perPage);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des messages: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les messages.');
        }
    }

    public function getMessage(string $discussionUuid, string $messageUuid)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $message = $discussion->messages()->find($messageUuid);
            if (!$message) {
                throw new Exception('Message non trouvé.');
            }
            return $message->load('attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération du message: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer le message.');
        }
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

    public function addParticipants(string $discussionUuid, array $employeeUuids)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $employeeIds = $this->findEmployeeIds($employeeUuids); // Converte les UUIDs en IDs
            $discussion->employees()->syncWithoutDetaching($employeeIds);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            throw new Exception('Impossible d\'ajouter les participants.');
        }
    }

    public function removeParticipant(string $discussionUuid, array $employeeUuids)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            //utiliser les ids des employés ici
            $employeeIds = $this->findEmployeeIds($employeeUuids);
            $discussion->employees()->detach($employeeIds);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du participant: ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le participant.');
        }
    }

    public function searchMessages(string $discussionUuid, string $query)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->messages()
                ->where('content', 'like', "%{$query}%")
                ->get();
        } catch (Exception $e) {
            Log::error('Erreur lors de la recherche des messages: ' . $e->getMessage());
            throw new Exception('Impossible de rechercher les messages.');
        }
    }

    public function archiveDiscussion(string $uuid)
    {
        try {
            $discussion = $this->repository->findByUuid($uuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $discussion->update(['is_archived' => true, 'archived_at' => now()]);
            return $discussion;
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'archivage de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible d\'archiver la discussion.');
        }
    }
}
