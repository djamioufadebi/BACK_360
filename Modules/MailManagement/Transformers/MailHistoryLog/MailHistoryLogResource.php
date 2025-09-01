<?php

namespace Modules\MailManagement\Transformers\MailHistoryLog;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\AccessManagement\Transformers\UserResource;

class MailHistoryLogResource extends JsonResource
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
            'mail' => MailItemResource::make($this->whenLoaded('mail')),
            'details' => $this->details,
            'action' => $this->action,
            'instruction' => $this->instruction,
            'done_by' => $this->done_by,
            'done_at' => $this->done_at,
            'remarks' => $this->remarks,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
