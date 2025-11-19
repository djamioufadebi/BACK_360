<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Enums\TicketStatuses;
use Modules\ClientManagement\Enums\TicketPriorities;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Transformers\Department\DepartmentResource;

class TicketResource extends JsonResource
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
            'reference' => $this->reference,
            'priority' => TicketPriorities::getLabel($this->priority),
            'object' => $this->object,
            'description' => $this->description,
            'status' => TicketStatuses::getLabel($this->status),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'client' => new ClientResource($this->whenLoaded('client')),
            'treated_by' => new EmployeeResource($this->whenLoaded('executor')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
