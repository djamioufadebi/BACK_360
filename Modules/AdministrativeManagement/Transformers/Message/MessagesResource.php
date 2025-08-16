<?php

namespace Modules\AdministrativeManagement\Transformers\Message;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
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
            'id' => $this->id,
            'discussion_id' => $this->discussion_id,
            'sender' => $this->sender ? [
                'id' => $this->sender->id,
                'name' => $this->sender->first_name ?? '',
                'last_name' => $this->sender->last_name ?? '',
            ] : null,
            'content' => $this->content,
            'read' => $this->read,
            'read_at' => $this->read_at,
            'sent_at' => $this->sent_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'attachments' => AttachmentResource::collection($this->whenLoaded('attachments')),
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }

}


