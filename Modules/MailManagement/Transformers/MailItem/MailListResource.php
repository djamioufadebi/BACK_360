<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Modules\MailManagement\Enums\MailItemType;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Enums\MailItemPriority;
use Modules\MailManagement\Enums\MailItemConfidentiality;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Transformers\MailAttachment\MailAttachmentResource;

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
            'internal_reference' => $this->internal_reference,
            'mail_type' => MailItemType::getLabel($this->mail_type),
            'mail_priority' => MailItemPriority::getLabel($this->mail_priority),
            'mail_confidentiality' => MailItemConfidentiality::getLabel($this->mail_confidentiality),
            'sender_id' => $this->sender_id,
            'sender'  => ContactResource::make($this->whenLoaded('sender')),
            'recipient_id' => $this->recipient_id,
            'recipient'  => ContactResource::make($this->whenLoaded('recipient')),
            'attachments' => $this->whenLoaded('attachments', fn () => MailAttachmentResource::collection($this->attachments)),
            'status' => $this->status,
            'submission_deadline' => $this->submission_deadline,
        ];
    }
}
