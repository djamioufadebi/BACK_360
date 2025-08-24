<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Repositories\Contracts\DiscussionInterface;
use Modules\AdministrativeManagement\Transformers\Discussion\DiscussionResource;

class DiscussionRepository implements DiscussionInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Discussion::with('employees', 'messages.attachments');

        $discussions = customMultipleResearch(
            $query,
            $request->only([
                'q',
                'filter_by_id',
                'sort_by',
                'sort_order',
                'per_page'
            ]),
            [
                'uuid',
                'title',
                'created_by',
                'description',
                'status',
                'is_active',
                'updated_by',
                'is_archived',
                'archived_at',
            ],
            'id'
        );

        return DiscussionResource::collection($discussions);
    }

    public function create(array $data): Discussion
    {
        return Discussion::create($data);
    }

    public function findByUuid($uuid): Discussion
    {
        $discussion = Discussion::where('uuid', $uuid)->first();
        if (!$discussion) {
            throw new ModelNotFoundException('Discussion non trouvée.');
        }
        return $discussion;
    }

    public function findById($id): Discussion
    {
        $discussion = Discussion::where('id', $id)->first();
        if (!$discussion) {
            throw new ModelNotFoundException('Discussion non trouvée.');
        }
        return $discussion;
    }

    public function findMessageByUuid($uuid): Message
    {
        $message = Message::with(['attachments'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        return $message;
    }

    public function update(Discussion $discussion, array $data): Discussion
    {
        $discussion->update($data);
        return $discussion;
    }


    public function delete(Discussion $discussion): bool
    {
        $discussion->delete();
        return true;
    }

    /**
     * Synchronize employees for a discussion, adding new ones and optionally removing specified ones.
     *
     * @param string $discussionUuid The UUID of the discussion
     * @param array $employeeIds The array of employee IDs to add
     * @param array|null $employeeIdsToRemove The array of employee IDs to remove (optional)
     */
    /*public function syncEmployees(Discussion $discussion, array $data): Discussion
    {

        // Identifier les nouveaux employés à ajouter (ceux qui ne sont pas déjà présents)
        $employeesToAdd = array_diff($data['employee_ids'], $discussion->employees()->pluck('employee_id')->toArray());

        // Ajouter les nouveaux employés sans détacher les existants
        if (!empty($employeesToAdd)) {
            $discussion->employees()->syncWithoutDetaching(array_fill_keys($employeesToAdd, []));
        }

        // Retirer les employés spécifiés (si un tableau de suppression est fourni)
        if ($employeeIdsToRemove !== null && !empty($employeeIdsToRemove)) {
            $employeesToRemove = array_intersect($data['employee_ids_to_remove'], $currentEmployeeIds);
            if (!empty($employeesToRemove)) {
                $discussion->employees()->detach($employeesToRemove);
            }
        }
    }*/

    public function createMessage(Discussion $discussion, array $data): Message
    {
        return Message::create([
            'discussion_id' => $discussion->id,
            'sender_id' => $data['sender_id'],
            'content' => $data['content'],
        ]);
    }

    public function attachFile(Message $message, string $filePath, string $fileName): MessageAttachment
    {
        return MessageAttachment::create([
            'message_id' => $message->id,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);
    }


    public function updateMessage(Message $message, array $data)
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }
        $message->update($data);
        return $message;
    }

    public function deleteMessage(Message $message)
    {
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
        }
        $message->delete();
        return $message;
    }


    public function attachFiles(Message $message, array $filePaths): Message
    {
        foreach ($filePaths as $path) {
            MessageAttachment::create(['message_id' => $message->id, 'file_path' => $path]);
        }
        return $message;
    }
}
