<?php

namespace Modules\AdministrativeManagement\Transformers\Message;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\AdministrativeManagement\Transformers\Attachment\AttachmentResource;

class MessageResource extends JsonResource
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
            'content' => $this->content,
            'read' => $this->read,
            'sender' => $this->whenLoaded('sender', fn () => [
                //'uuid' => $this->sender->uuid,
                'first_name' => $this->sender->first_name,
                'last_name' => $this->sender->last_name,
                'email' => $this->sender->email,
            ]),
            //'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'attachments' => $this->whenLoaded('attachments', fn () => AttachmentResource::collection($this->attachments)),
            'read_at' => $this->read_at?->format('Y-m-d H:i:s'),
            'sent_at' => $this->sent_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
        ];
    }
}
