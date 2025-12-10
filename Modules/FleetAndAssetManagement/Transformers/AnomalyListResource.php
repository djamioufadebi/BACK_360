<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Enums\AnomalyStatus;
use Modules\FleetAndAssetManagement\Enums\AnomalySeverityType;

class AnomalyListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return[
            'uuid'=>$this->uuid,
            'equipment' => new EquipmentResource($this->whenLoaded('equipment')),
            'logbook_entry_id'=>$this->logbook_entry_id,
            'reported_at'=>$this->reported_at?->format('Y-m-d H:i:s'),
            'anomaly_date'=>$this->anomaly_date?->format('Y-m-d'),
            'title'=>$this->title,
            'severity'=>$this->severity,
            'severity_type'=>AnomalySeverityType::getLabel($this->severity),
            'status'=>$this->status,
            'status_label'=>AnomalyStatus::getLabel($this->status),
            'resolved_at'=>$this->resolved_at?->format('Y-m-d H:i:s'),
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
