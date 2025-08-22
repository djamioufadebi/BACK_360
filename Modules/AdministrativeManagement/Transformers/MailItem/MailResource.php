<?php

namespace Modules\AdministrativeManagement\Transformers\MailItem;

use Illuminate\Http\Resources\Json\JsonResource;

class MailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'id' => $this->id,
            'subject' => $this->subject,
            'reference_code' => $this->reference_code,
            'mail_type' => $this->mail_type,
            'priority' => $this->priority,
            'confidentiality' => $this->confidentiality,
            'sender_id' => $this->sender_id,
            'recipient_id' => $this->recipient_id,
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'content' => $this->content,
            'status' => $this->status,
            'is_started' => $this->is_started,
            'is_published' => $this->is_published,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'archived_by' => $this->archived_by,
            'archived_at' => $this->archived_at,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
