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
use Modules\HRmanagement\Services\NotificationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Emails\DiscussionMail;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\DiscussionRepository;

class DiscussionService
{

    public function __construct(protected DiscussionRepository $repository, protected FileService $fileService, protected NotificationService $notificationService) {}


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
        $employees = Employee::whereIn('id', $employees)->get();
        return $employees;
    }


    /**
     * Envoi de notification via le service de notification
     */
    public function sendNotification(Discussion $discussion, array $employees, string $action)
    {
        // Récupération des employés findEmployees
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
        $discussion = $this->repository->create($data);
        if (isset($data['employees']) && !empty($data['employees'])) {
            $this->addParticipants($discussion, $data['employees']);
        }
        return $discussion->fresh('employees', 'messages');
    }


    public function updateDiscussion(Discussion $discussion, array $data): Discussion
    {
        $discussion->update($data);
        if (isset($data['employees'])) {
            $discussion->employees()->sync($data['employees']);
        }
        return $discussion->fresh('employees', 'messages');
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
        }
        else {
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
