<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Enums\EveryUnit;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FleetAndAssetManagement\Enums\MaintenanceType;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentTypeResource;

class MaintenancePlanResource extends JsonResource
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
            'uuid'=>$this->uuid,
            'equipment' => new EquipmentResource($this->whenLoaded('equipment')),
            'equipment_type' => new EquipmentTypeResource($this->whenLoaded('equipment_type')),
            'name'=>$this->name,
            'type'=> $this->type,
            'type_label'=> MaintenanceType::getLabel($this->type),
            'every_value'=>$this->every_value,
            'every_unit'=> $this->every_unit,
            'every_unit_label'=> EveryUnit::getLabel($this->every_unit),
            'next_due_km'=>$this->next_due_km,
            'next_due_hours'=>$this->next_due_hours,
            'next_due_date'=>$this->next_due_date?->format('Y-m-d'),
            'last_done_at'=>$this->last_done_at?->format('Y-m-d H:i:s'),
            'is_active'=>(bool)$this->is_active,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'updater' => new UserResource($this->whenLoaded('updater')),
        ];
    }
}
