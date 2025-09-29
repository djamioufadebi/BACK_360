<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'mail_type' => $this->mail_type,
            'mail_date' => $this->mail_date,
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'status' => $this->status,
        ];
    }
}
