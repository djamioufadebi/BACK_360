<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class MailCommentResource extends JsonResource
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
            'comment' => $this->comment,
            'mail_id' => $this->mail_id,
            'created_by' => UserResource::make($this->whenLoaded('creator')),
            'updated_by' => UserResource::make($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
