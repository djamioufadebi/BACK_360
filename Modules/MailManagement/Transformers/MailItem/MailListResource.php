<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Enums\MailItemType;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Enums\MailItemPriority;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\MailManagement\Enums\MailItemConfidentiality;
use Modules\MailManagement\Transformers\MailNatureResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;

class MailListResource extends JsonResource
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
            'status' => $this->status,
            'status_label' => MailStatus::getLabel($this->status),
            'confidentiality' => $this->confidentiality,
            'confidentiality_label' => MailItemConfidentiality::getLabel($this->confidentiality),
            'internal_reference' => $this->internal_reference,
            'mail_type' => $this->mail_type,
            'mail_type_label' => MailItemType::getLabel($this->mail_type),
            'priority' => $this->priority,
            'priority_label' => MailItemPriority::getLabel($this->priority),
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'mail_date' => $this->mail_date,
            'mail_nature' => $this->whenLoaded('mailNature', fn() => MailNatureResource::make($this->whenLoaded('mailNature'))),
            'assignments' => $this->whenLoaded('assignments', fn() => MailAssignmentResource::collection($this->assignments)),
            'is_archived' => $this->is_archived,
            'is_submitted' => $this->is_submitted,
            'submission_deadline' => $this->submission_deadline,
            'submit_date' => $this->submit_date,
            'sender_id' => $this->sender_id,
            'sender'  => ContactResource::make($this->whenLoaded('sender')),
            'recipient_id' => $this->recipient_id,
            'in_response_to_uuid' => $this->in_response_to_uuid,
            'recipient'  => ContactResource::make($this->whenLoaded('recipient')),
            'return_reason' => $this->return_reason,
            'returned_at' => $this->returned_at?->format('Y-m-d H:i:s'),
            'returned_by' => UserResource::make($this->whenLoaded('returnedBy')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}
