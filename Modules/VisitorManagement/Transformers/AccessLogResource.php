<?php

namespace Modules\VisitorManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\VisitorManagement\Enums\AccessLogType;
use Modules\VisitorManagement\Enums\AccessLogStatus;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\VisitorManagement\Transformers\AccessZoneResource;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;

class AccessLogResource extends JsonResource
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
            'visit' => new VisitResource($this->whenLoaded('visit')),
            'zone' => new AccessZoneResource($this->whenLoaded('zone')),
            'accessed_at' => $this->accessed_at->format('Y-m-d H:i:s'),
            'authorized_by' => $this->authorized_by,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'action_type' => $this->action_type,
            'action_type_label' => AccessLogType::getLabel($this->action_type),
            'status' => $this->status,
            'status_label' => AccessLogStatus::getLabel($this->status),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
