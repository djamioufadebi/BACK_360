<?php

namespace Modules\MailManagement\Transformers\Basket;

use Illuminate\Http\Resources\Json\JsonResource;

class BasketResource extends JsonResource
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
            'uuid'        => $this->uuid,
            'code'        => $this->code,
            'label'       => $this->label,
            'description' => $this->description,
            'icon'        => $this->icon,
            'type'        => $this->type,
            'owner_id'    => $this->owner_id,
            'scope'       => $this->scope,
            'filter_mode' => $this->filter_mode,
            'filter_json' => $this->filter_json,
            'options'     => $this->options,
            'is_active'   => (bool) $this->is_active,
            'order_index' => $this->order_index,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
