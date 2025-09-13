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

    public function getAllDiscussions(Request $request): AnonymousResourceCollection
    {
        return $this->repository->all($request);
    }

    public function findByUuid($uuid): Discussion
    {
        $discussion = $this->repository->findByUuid($uuid);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        return $discussion->load('employees', 'messages');
    }

    public function findEmployees(array $employees): Collection
    {
        return Employee::whereIn('id', $employees)->get();
    }

    protected function authorizeDiscussionAccess(Discussion $discussion): void
    {
        $user = auth()->user();
        if (!$user->target || !$discussion->employees->contains($user->target->id)) {
            throw new Exception('Vous n\'avez pas accès à cette discussion.', 403);
        }
    }

    protected function getCreatorEmployee(): ?Employee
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

    public function findById($id): Discussion
    {
        $discussion = $this->repository->findById($id);
        if (!$discussion) {
            throw new Exception('Discussion non trouvée.');
        }
        return $discussion->load('employees', 'messages');
    }

    public function createDiscussion(array $data): Discussion
    {
        return DB::transaction(function () use ($data) {
            $discussion = $this->repository->create($data);

            // Récupérer l'employé lié au créateur (null si non associé)
            $creatorEmployee = $this->getCreatorEmployee();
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

 
    public function updateDiscussion(Discussion $discussion, array $data): Discussion
    {
        return DB::transaction(function () use ($discussion, $data) {
            $discussion->update($data);

            // Récupérer l'employé lié au créateur (null si non associé)
            $creatorEmployee = $this->getCreatorEmployee();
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

    public function deleteDiscussion(Discussion $discussion): bool
    {
        DB::beginTransaction();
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

    public function addParticipants(Discussion $discussion, array $employees)
    {
        $this->sendNotification($discussion, $employees, 'added');
        $discussion->employees()->syncWithoutDetaching($employees);
        return $discussion->load('employees');
    }

    public function removeParticipant(Discussion $discussion, array $employees)
    {
        $this->sendNotification($discussion, $employees, 'removed');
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

    public function disableDiscussion(Discussion $discussion): Discussion
    {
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

