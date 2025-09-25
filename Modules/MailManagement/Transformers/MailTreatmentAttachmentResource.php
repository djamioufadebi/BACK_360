<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;

class MailTreatmentAttachmentResource extends JsonResource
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
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'file_type' => $this->file_type,
            'created_by' => UserResource::make($this->whenLoaded('creator')),
            'updated_by' => UserResource::make($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
