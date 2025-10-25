<?php

namespace Modules\MailManagement\Transformers\Contact;

use Modules\AccessManagement\Transformers\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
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
            'full_name' => $this->full_name,
            'type' => $this->type,
            'function' => $this->function,
            'organization' => $this->organization,
            'type_client' => $this->type_client,
            'ifu' => $this->ifu,
            'rccm' => $this->rccm,
            'social_reason' => $this->social_reason,
            'phone2' => $this->phone2,
            'phone3' => $this->phone3,
            'logo' => $this->logo,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'notes' => $this->notes,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
