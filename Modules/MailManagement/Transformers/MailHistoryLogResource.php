<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;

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
            'id' => $this->id,
            'mail_id' => $this->mail_id,
            'mail' => MailItemResource::make($this->whenLoaded('mail')),
            'details' => $this->details,
            'action' => $this->action,
            'instruction' => $this->instruction,
            'done_by' => $this->done_by,
            'done_at' => $this->done_at,
            'remarks' => $this->remarks,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
