<?php

namespace Modules\HRManagement\Transformers\Group;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class GroupResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            // Champs sensibles masqués sauf pour les admins
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            // Ajout de la liste des employés associés au groupe
            'employee_count' => $this->whenLoaded('employees', fn() => $this->employees->count()),
        ];
    }
}
