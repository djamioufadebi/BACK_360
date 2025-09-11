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
        //$query = Discussion::with('employees', 'messages')->orderBy('created_at', 'desc');
        //L'utiliseur recupère les discussions auxquelles il est participant, sauf s'il est admin
        $query = Discussion::with('employees', 'messages', 'messages.attachments')->whereHas('employees', function ($query) {
            $query->where('employees.id', auth()->id());
        })->orderBy('created_at', 'desc');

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
        return $discussion->refresh();
    }


    public function delete(Discussion $discussion): bool
    {
        $discussion->delete();
        return true;
    }

    public function createMessage($uuid, array $data): Message
    {
        $discussion = $this->findByUuid($uuid);
        $data['discussion_id'] = $discussion->id;
        return Message::create($data);
    }

    public function attachFile($uuid, string $filePath, string $fileName): MessageAttachment
    {
        $message = $this->findMessageByUuid($uuid);
        return MessageAttachment::create([
            'message_id' => $message->id,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);
    }


    public function updateMessage($uuid, Message $message, array $data)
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
