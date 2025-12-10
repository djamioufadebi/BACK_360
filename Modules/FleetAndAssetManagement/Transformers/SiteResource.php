<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Enums\SiteType;
use Modules\FleetAndAssetManagement\Enums\SiteStatus;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class SiteResource extends JsonResource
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
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'type_label' => SiteType::getLabel($this->type),
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'status' => $this->status,
            'status_label' => SiteStatus::getLabel($this->status),
            'zip_code' => $this->zip_code,
            'country' => $this->country,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_active' => $this->is_active,
            'responsible_name' => $this->responsible_name,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'manager' => new EmployeeResource($this->whenLoaded('manager')),
            'equipments' => EquipmentResource::collection($this->whenLoaded('equipments')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
