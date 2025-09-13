<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\AccessManagement\Services\FileService;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\HRManagement\Services\NotificationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Emails\DiscussionMail;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\DiscussionRepository;

class DiscussionService
{
    public function __construct(
        protected DiscussionRepository $repository, 
        protected FileService $fileService, 
        protected NotificationService $notificationService
    ) {}

    /**
     * Vérifie si l'utilisateur authentifié est autorisé à accéder à la discussion.
     *
     * @param Discussion $discussion
     * @throws Exception Si l'utilisateur n'est pas autorisé
     * @return void
     */
    public function authorizeDiscussionAccess(Discussion $discussion): void
    {
        $user = auth()->user();
        if (!$user->target || !$discussion->employees->contains($user->target->id)) {
            throw new AuthorizationException('Vous n\'avez pas accès à cette discussion.', 403);
        }
    }

    /**
     * Récupère toutes les discussions.
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function getAllDiscussions(Request $request): AnonymousResourceCollection
    {
        return $this->repository->all($request);
    }

    /**
     * Récupère une discussion par son uuid.
     *
     * @param string $uuid
     * @return Discussion
     * @throws Exception Si la discussion n'est pas trouvée
     */
    public function findByUuid($uuid): Discussion
    {
        $discussion = $this->repository->findByUuid($uuid);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        $this->authorizeDiscussionAccess($discussion);
        return $discussion->load('employees', 'messages');
    }

    /**
     * Récupère les employés par leur id.
     *
     * @param array $employees
     * @return Collection
     */
    public function findEmployees(array $employees): Collection
    {
        return Employee::whereIn('id', $employees)->get();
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
        if (!$employee) {
            return null;
        }
        return $employee;
    }


    public function sendNotification(Discussion $discussion, array $employees, string $action)
    {
        $employeesData = $this->findEmployees($employees);
        foreach ($employeesData as $employee) {
            $emailData = [
                'discussion' => $discussion,
                'action' => $action,
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'discussion_title' => $discussion->title,
                'description' => $discussion->description,
                'url' => url('/discussions/' . $discussion->uuid),
            ];
            Mail::to($employee->email)->queue(new DiscussionMail($discussion, $emailData));
        }
    }

    /**
     * Récupère une discussion par son id.
     *
     * @param int $id
     * @return Discussion
     * @throws Exception Si la discussion n'est pas trouvée
     */
    public function findById($id): Discussion
    {
        $discussion = $this->repository->findById($id);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        return $discussion->load('employees', 'messages');
    }

    /**
     * Crée une discussion.
     *
     * @param array $data
     * @return Discussion
     */
    public function createDiscussion(array $data): Discussion
    {
        return DB::transaction(function () use ($data) {
            $discussion = $this->repository->create($data);

            // Récupérer l'employé lié au créateur (null si non associé)
            $creatorEmployee = $this->getEmployeeByUser();
            if ($creatorEmployee) {
                $creatorId = $creatorEmployee->id;
                $discussion->employees()->syncWithoutDetaching([$creatorId]);
            }

            // Ajouter les autres participants
            if (isset($data['employees']) && !empty($data['employees'])) {
                $this->addParticipants($discussion, $data['employees']);
            }

            return $discussion->fresh('employees', 'messages');
        });
    }

    /**
     * Met à jour une discussion.
     *
     * @param Discussion $discussion
     * @param array $data
     * @return Discussion
     */
    public function updateDiscussion(Discussion $discussion, array $data): Discussion
    {
        return DB::transaction(function () use ($discussion, $data) {
            $discussion->update($data);

            // Récupérer l'employé lié au créateur (null si non associé)
            $creatorEmployee = $this->getEmployeeByUser();
            if ($creatorEmployee) {
                $creatorId = $creatorEmployee->id;
            }
            $creatorId = $discussion->created_by ?? $creatorId;

            if (isset($data['employees']) && !empty($data['employees'])) {
                $employeesToSync = array_unique(array_merge([$creatorId], $data['employees']));
                $discussion->employees()->sync($employeesToSync);

                $newEmployees = array_diff($data['employees'], [$creatorId]);
                if (!empty($newEmployees)) {
                    $this->sendNotification($discussion, $newEmployees, 'added');
                }
            }

            return $discussion->fresh('employees', 'messages');
        });
    }

    /**
     * Gère les pièces jointes d'un message.
     *
     * @param int $messageId
     * @param array $attachments
     * @return void
     */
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

    /**
     * Supprime une discussion.
     *
     * @param Discussion $discussion
     * @return bool
     */
    public function deleteDiscussion(Discussion $discussion): bool
    {
        DB::beginTransaction();
        // seul un particpant peut supprimer une discussion
        $this->authorizeDiscussionAccess($discussion);
        try {
            foreach ($discussion->messages as $message) {
                foreach ($message->attachments as $attachment) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $attachment->file_path));
                    $attachment->delete();
                }
                $message->delete();
            }
            $discussion->employees()->detach();
            $discussion->delete();
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Récupère les messages d'une discussion.
     *
     * @param Discussion $discussion
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getMessages(Discussion $discussion, int $perPage)
    {
        $this->authorizeDiscussionAccess($discussion);
        return $discussion->messages()->paginate($perPage);
    }

    /**
     * Récupère un message.
     *
     * @param Discussion $discussion
     * @param Message $message
     * @return Message
     */
    public function getMessage(Discussion $discussion, Message $message)
    {
        $discussion = $this->repository->findByUuid($discussion->uuid);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        $message = $discussion->messages()->find($message->uuid);
        return $message->load('attachments');
    }

    /**
     * Ajoute des participants à une discussion.
     *
     * @param Discussion $discussion
     * @param array $employees
     * @return Discussion
     */
    public function addParticipants(Discussion $discussion, array $employees)
    {
        $this->sendNotification($discussion, $employees, 'added');
        // seul un particpant peut ajouter des participants
        $this->authorizeDiscussionAccess($discussion);
        $discussion->employees()->syncWithoutDetaching($employees);
        return $discussion->load('employees');
    }

    /**
     * Supprime un participant d'une discussion.
     *
     * @param Discussion $discussion
     * @param array $employees
     * @return Discussion
     */
    public function removeParticipant(Discussion $discussion, array $employees)
    {
        $this->sendNotification($discussion, $employees, 'removed');
        // seul un particpant peut supprimer des participants
        $this->authorizeDiscussionAccess($discussion);
        $discussion->employees()->detach($employees);
        return $discussion->load('employees');
    }

    /**
     * Recherche les messages d'une discussion.
     *
     * @param Discussion $discussion
     * @param string $query
     * @return Collection
     */
    public function searchMessages(Discussion $discussion, string $query): Collection
    {
        return $discussion->messages()
            ->where('content', 'like', "%{$query}%")
            ->get();
    }

    /**
     * Archive une discussion.
     *
     * @param Discussion $discussion
     * @return Discussion
     */
    public function archiveDiscussion(Discussion $discussion): Discussion
    {
        $discussion->update(['is_archived' => true, 'archived_at' => now()]);
        return $discussion;
    }

    /**
     * Désactive ou active une discussion.
     *
     * @param Discussion $discussion
     * @return Discussion
     */
    public function disableDiscussion(Discussion $discussion): Discussion
    {
        // seul un particpant peut desactiver une discussion
        $this->authorizeDiscussionAccess($discussion);
        if ($discussion->is_disabled) {
            $discussion->update([
                'is_disabled' => false,
                'disabled_at' => null,
                'status' => 'active',
                'is_active' => true
            ]);
        } else {
            $discussion->update([
                'is_disabled' => true,
                'disabled_at' => now(),
                'status' => 'disabled',
                'is_active' => false
            ]);
        }
        return $discussion->fresh(['employees']);
    }
}

