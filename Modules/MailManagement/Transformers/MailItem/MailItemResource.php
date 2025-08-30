<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\MailManagement\Transformers\MailHistoryLogResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Transformers\MailAttachment\MailAttachmentResource;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;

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
            // 'assignments' => $this->whenLoaded('assignments') ? MailAssignmentResource::collection($this->assignments) : null,
            //'attachments' => $this->whenLoaded('attachments') ? MailAttachmentResource::collection($this->attachments) : null,
            //'history_logs' => $this->whenLoaded('history_logs') ? MailHistoryLogResource::collection($this->history_logs) : null,
            'created_by' => $this->whenLoaded('creator') ? new UserResource($this->creator) : null,
            'updated_by' => $this->whenLoaded('editor') ? new UserResource($this->editor) : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
