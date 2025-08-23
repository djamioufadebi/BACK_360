<?php

namespace Modules\MailManagement\Transformers\MailAttachment;

use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'id' => $this->id,
            'mail_id' => $this->mail_id,
            'mail' => MailItemResource::make($this->whenLoaded('mail')),
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
