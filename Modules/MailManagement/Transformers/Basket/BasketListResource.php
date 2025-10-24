<?php

namespace Modules\MailManagement\Transformers\Basket;

use Illuminate\Http\Resources\Json\JsonResource;

class BasketListResource extends JsonResource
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
            'uuid'   => $this->uuid,
            'label'  => $this->label,
            'code'   => $this->code,
            'type'   => $this->type,
            'scope'  => $this->scope,
            'icon'   => $this->icon,
            'active' => (bool) $this->is_active,
        ];
    }
}
