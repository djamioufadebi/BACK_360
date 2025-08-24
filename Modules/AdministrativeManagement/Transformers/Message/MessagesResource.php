<?php

namespace Modules\AdministrativeManagement\Transformers\Message;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AdministrativeManagement\Transformers\Attachment\AttachmentResource;

class MessagesResource extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'uuid' => $this->uuid,
            'discussion_id' => $this->discussion_id,
            'sender' => $this->sender ? [
                'id' => $this->sender->id,
                'name' => $this->sender->first_name ?? '',
                'last_name' => $this->sender->last_name ?? '',
            ] : null,
            'content' => $this->content,
            'read' => $this->read,
            'read_at' => $this->read_at?->format('Y-m-d H:i:s'),
            'sent_at' => $this->sent_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'attachments' => AttachmentResource::collection($this->whenLoaded('attachments')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('updater')),
        ];
    }
}
