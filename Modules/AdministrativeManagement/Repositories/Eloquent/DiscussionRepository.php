<?php

namespace Modules\AdministrativeManagement\Repositories;

use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Repositories\Contracts\DiscussionInterface;

class DiscussionRepository implements DiscussionInterface
{
    public function getAll(int $perPage, string $sortBy, string $sortOrder)
    {
        return Discussion::with('employees')->orderBy($sortBy, $sortOrder)->paginate($perPage);
    }

    public function create(array $data)
    {
        return Discussion::create($data);
    }

    public function findByUuid(string $uuid)
    {
        return Discussion::with(['employees', 'messages.attachments'])->where('uuid', $uuid)->first();
    }

    public function syncEmployees(string $discussionUuid, array $employeeIds)
    {
        $discussion = $this->findByUuid($discussionUuid);
        $discussion->employees()->sync($employeeIds);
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
