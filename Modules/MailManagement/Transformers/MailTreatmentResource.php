<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\MailManagement\Transformers\MailTreatmentAttachmentResource;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;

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
            'status' => $this->status,
            'is_validated' => $this->is_validated,
            'validated_at' => $this->validated_at,
            'assignment' => MailAssignmentResource::make($this->whenLoaded('assignment')),
            'attachments' => MailTreatmentAttachmentResource::collection($this->whenLoaded('attachments')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];

    }
}
