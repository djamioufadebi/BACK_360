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
    public function getAll(Request $request): AnonymousResourceCollection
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

        if ($discussions->isEmpty()) {
            Log::warning('Aucune donnée de discussion trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return DiscussionResource::collection($discussions);
    }



    public function create(array $data)
    {
        return Discussion::create($data);
    }

    public function findByUuid(string $uuid)
    {
        $discussion = Discussion::with(['employees', 'messages.attachments'])->where('uuid', $uuid)->first();
        if (!$discussion) {
            throw new ModelNotFoundException('Discussion non trouvée.');
        }
        return $discussion;
    }

    public function findMessageByUuid(string $uuid)
    {
        $message = Message::with(['attachments'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        return $message;
    }

    // Update an existing discussion.
    public function update(string $uuid, array $data)
    {
        $discussion = $this->findByUuid($uuid);
        if ($discussion) {
            $discussion->update($data);
            return $discussion;
        }
        return null;
    }

    /**
     * Synchronize employees for a discussion, adding new ones and optionally removing specified ones.
     *
     * @param string $discussionUuid The UUID of the discussion
     * @param array $employeeIds The array of employee IDs to add
     * @param array|null $employeeIdsToRemove The array of employee IDs to remove (optional)
     */
    public function syncEmployees(string $discussionUuid, array $employeeIds, array $employeeIdsToRemove = null)
    {
        $discussion = $this->findByUuid($discussionUuid);
        if ($discussion) {
            $discussionId = $discussion->id;
            Log::debug('Syncing employees for discussion ID: ' . $discussionId, [
                'employee_ids' => $employeeIds,
                'employee_ids_to_remove' => $employeeIdsToRemove,
            ]);

            // Récupérer les employés actuels
            $currentEmployeeIds = $discussion->employees()->pluck('employee_id')->toArray();

            // Identifier les nouveaux employés à ajouter (ceux qui ne sont pas déjà présents)
            $employeesToAdd = array_diff($employeeIds, $currentEmployeeIds);

            // Ajouter les nouveaux employés sans détacher les existants
            if (!empty($employeesToAdd)) {
                $discussion->employees()->syncWithoutDetaching(array_fill_keys($employeesToAdd, []));
            }

            // Retirer les employés spécifiés (si un tableau de suppression est fourni)
            if ($employeeIdsToRemove !== null && !empty($employeeIdsToRemove)) {
                $employeesToRemove = array_intersect($employeeIdsToRemove, $currentEmployeeIds);
                if (!empty($employeesToRemove)) {
                    $discussion->employees()->detach($employeesToRemove);
                }
            }
        }
    }

    public function createMessage(string $discussionUuid, array $data)
    {
        return Message::create([
            'discussion_id' => $discussionUuid,
            'sender_id' => $data['sender_id'],
            'content' => $data['content'],
        ]);
    }

    public function attachFile(int $messageId, string $filePath, string $fileName)
    {
        MessageAttachment::create([
            'message_id' => $messageId,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);
    }


    public function updateMessage(string $uuid, array $data)
    {
        $message = $this->findMessageByUuid($uuid);
        if (!$message) {
            throw new Exception('Message non trouvé.');
        }
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à modifier ce message.');
        }
        $message->update($data);
        return $message;
    }

    public function deleteMessage(string $uuid)
    {
        $message = $this->findMessageByUuid($uuid);
        if (!$message) {
            throw new Exception('Message non trouvé.');
        }
        if ($message->sender_id !== auth()->id()) {
            throw new Exception('Vous n\'êtes pas autorisé à supprimer ce message.');
        }
        $message->delete();
        return $message;
    }


    public function attachFiles(int $messageId, array $filePaths)
    {
        foreach ($filePaths as $path) {
            MessageAttachment::create(['message_id' => $messageId, 'file_path' => $path]);
        }
    }
}
