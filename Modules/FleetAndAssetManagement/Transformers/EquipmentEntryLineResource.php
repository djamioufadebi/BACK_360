<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class EquipmentEntryLineResource extends JsonResource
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
            'quantity' => $this->quantity,
            'batch_number' => $this->batch_number,
            'equipment' => $this->equipment ? new EquipmentResource($this->equipment) : null,
            'comment' => $this->comment,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
