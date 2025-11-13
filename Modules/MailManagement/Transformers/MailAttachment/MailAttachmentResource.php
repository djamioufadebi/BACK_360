<?php

namespace Modules\MailManagement\Transformers\MailAttachment;

use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class MailAttachmentResource extends JsonResource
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
            'mail_id' => $this->mail_id,
            'mailit' => MailItemResource::make($this->whenLoaded('mail')),
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            // 'file_type' => $this->file_type,
            // 'file_size' => $this->file_size,
            'attachment_type' => $this->attachment_type,
            'attachment_type_name' => $this->attachment_type_name,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
    
}
