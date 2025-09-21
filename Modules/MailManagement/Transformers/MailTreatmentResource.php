<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;

class MailTreatmentResource extends JsonResource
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
            
            'attachments' => DocumentResource::collection($this->documents),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
