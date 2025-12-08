<?php

namespace Modules\VisitorManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\VisitorManagement\Enums\AccessLogType;
use Modules\VisitorManagement\Enums\AccessLogStatus;
use Modules\VisitorManagement\Transformers\AccessZoneResource;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;

class AccessLogListResource extends JsonResource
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
            //visit : afficher le uuid  'purpose', 'notes','checkin_time', 'checkout_time',
            'visit' => new VisitResource($this->whenLoaded('visit')
              , [ 'purpose', 'notes','checkin_time', 'checkout_time']),
            //zone : afficher le uuid et le name de la zone
            'zone' => new AccessZoneResource($this->whenLoaded('zone')
              , ['uuid', 'name']),
            'status' => $this->status,
            'status_label' => AccessLogStatus::getLabel($this->status),
            'action_type' => $this->action_type,
            'action_type_label' => AccessLogType::getLabel($this->action_type),
            'accessed_at' => $this->accessed_at->format('Y-m-d H:i:s'),
            'authorized_by' => $this->authorized_by,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
