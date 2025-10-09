<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Enums\MailItemType;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Enums\MailItemPriority;
use Modules\MailManagement\Enums\MailItemConfidentiality;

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
            'priority' => $this->priority,
            'confidentiality' => $this->confidentiality,
            'internal_reference' => $this->internal_reference,
            'mail_type' => MailItemType::getLabel($this->mail_type),
            'mail_priority' => MailItemPriority::getLabel($this->priority),
            'mail_confidentiality' => MailItemConfidentiality::getLabel($this->confidentiality),
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'content' => $this->content,
            'decision' => $this->decision,
            'status' => $this->status,
            'status_label' => MailStatus::getLabel($this->status),
            'is_archived' => $this->is_archived,
            'is_submitted' => $this->is_submitted,
            'submission_deadline' => $this->submission_deadline,
            'submit_date' => $this->submit_date,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}
