<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class OtherCaracteristicResource extends JsonResource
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
            'label' => $this->label,
            'type_label' => $this->type_label,
            'value' => $this->value,
        ];
    }
}
