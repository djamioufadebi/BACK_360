<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Repositories\Contracts\DiscussionInterface;
use Modules\AdministrativeManagement\Transformers\Discussion\DiscussionResource;

class DiscussionRepository implements DiscussionInterface
{
    public function getAll(Request $request): AnonymousResourceCollection
    {
        $query = Discussion::with('employees');

        $discussions = customMultipleResearch(
            $query,
            $request->only([
            'q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'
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
        return Discussion::with(['employees', 'messages.attachments'])->where('uuid', $uuid)->first();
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

    public function attachFiles(int $messageId, array $filePaths)
    {
        foreach ($filePaths as $path) {
            MessageAttachment::create(['message_id' => $messageId, 'file_path' => $path]);
        }
    }



}
