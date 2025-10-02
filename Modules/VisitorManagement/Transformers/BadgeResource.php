<?php

namespace Modules\VisitorManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;

class badgeResource extends JsonResource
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
            'assigned_to_visit_id' => $this->assigned_to_visit_id,
            'badge_code' => $this->badge_code,
            'status' => $this->status,
            'is_active' => $this->is_active,
            'issued_at' => $this->issued_at,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'visit' => new VisitResource($this->whenLoaded('visit')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
