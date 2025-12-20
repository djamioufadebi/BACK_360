<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\FleetAndAssetManagement\Enums\EquipmentStatus;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Transformers\Department\DepartmentResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentStockResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentMovementResource;

class EquipmentResource extends JsonResource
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
            'brand' => $this->brand,
            'model' => $this->model,
            'serial_number' => $this->serial_number,
            'status' => $this->status,
            'status_label' => EquipmentStatus::getLabel($this->status),
            'is_active' => $this->is_active,

            'equipment_type' => $this->whenLoaded('equipmentType', function () {
                return [
                    'uuid' => $this->equipmentType->uuid,
                    'name' => $this->equipmentType->name,
                    'description' => $this->equipmentType->description,
                    'characteristic_schema' => $this->equipmentType->characteristic,  // structure du type
                ];
            }),
            'characteristic' => $this->characteristic ?? [],
            'metadata' => $this->metadata ?? [],

            'current_site' => new SiteResource($this->whenLoaded('site')),
            
            'driver' => new EmployeeResource($this->whenLoaded('driver')),
            'department' => new DepartmentResource($this->whenLoaded('department')),

            'current_holder' => $this->whenLoaded('currentHolder', function () {
                return [
                    'uuid' => $this->currentHolder->uuid ?? null,
                    'first_name' => $this->currentHolder->first_name ?? null,
                    'last_name' => $this->currentHolder->last_name ?? null,
                ];
            }),
            'stock' => new EquipmentStockResource($this->whenLoaded('stock')),
            'logbook_entries' => LogbookEntryResource::collection($this->whenLoaded('logbookEntries')),
            'anomalies' => AnomalyResource::collection($this->whenLoaded('anomalies')),
            'assignments' => EquipmentAssignmentResource::collection($this->whenLoaded('assignments')),
            'maintenance_plans' => MaintenancePlanResource::collection($this->whenLoaded('maintenancePlans')),
            'movements' => EquipmentMovementResource::collection($this->whenLoaded('movements')),
            'maintenance_jobs' => MaintenanceJobResource::collection($this->whenLoaded('maintenanceJobs')),
            'documents' => $this->document ? $this->document->transform(function ($doc) {
                return [
                    'id' => $doc->id,
                    'type' => $doc->type,
                    'file' => $doc->file,
                    'title' => $doc->title,
                ];
            }) : [],
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),

        ];
    }
}
