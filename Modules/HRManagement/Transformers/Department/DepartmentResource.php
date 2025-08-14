<?php

namespace Modules\HRManagement\Transformers\Department;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class DepartmentResource extends JsonResource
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
            'id' => $this->id,
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
            'department_manager' => $this->department_manager,
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->format('Y-m-d H:i:s') : null,
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            // Champs sensibles masqués sauf pour les admins
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}


