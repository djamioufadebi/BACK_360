<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Transformers\MailHistoryLogResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Transformers\MailAttachment\MailAttachmentResource;


class MailItemResource extends JsonResource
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
            'subject' => $this->subject,
            'reference_code' => $this->reference_code,
            'mail_type' => $this->mail_type,
            'priority' => $this->priority,
            'confidentiality' => $this->confidentiality,
            'sender_id' => $this->sender_id,
            'sender'  => ContactResource::make($this->whenLoaded('sender')),
            'recipient_id' => $this->recipient_id,
            'recipient'  => ContactResource::make($this->whenLoaded('recipient')),
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'content' => $this->content,
            'status' => $this->status,
            'is_archived' => $this->is_archived,
            'archived_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->archived_by),
            'archived_at' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->archived_at),
            'attachments' => MailAttachmentResource::collection($this->whenLoaded('attachments')),
            'history_logs' => MailHistoryLogResource::collection($this->whenLoaded('history_logs')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
