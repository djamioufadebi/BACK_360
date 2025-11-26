<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Enums\EquipmentStatus;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;

class EquipmentListResource extends JsonResource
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
            'name' => $this->name,
            'brand' => $this->brand,
            'model' => $this->model,
            'serial_number' => $this->serial_number,
            'characteristic' => $this->characteristic,
            'status' => $this->status,
            'status_label' => EquipmentStatus::getLabel($this->status),
            'is_active' => $this->is_active,
            //aficher juste le uuid et le nom du site
            'current_site' => new SiteResource($this->whenLoaded('site')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}
