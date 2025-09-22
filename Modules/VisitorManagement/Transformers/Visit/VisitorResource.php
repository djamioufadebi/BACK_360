<?php

namespace Modules\VisitorManagement\Transformers\Visit;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class VisitorResource extends JsonResource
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
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'organization' => $this->organization,
            'identity_doc_type' => $this->identity_doc_type,
            'identity_number' => $this->identity_number,

            'visit' => new VisitResource($this->whenLoaded('visit')),
            'employee_visited' => new EmployeeResource($this->whenLoaded('employeeVisited')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
