<?php

namespace Modules\HRManagement\Transformers\Employee;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Department\DepartmentResource;

class EmployeeResource extends JsonResource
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
            'id'   => $this->id,
            'matricule' => $this->matricule,
            'cnss_number' => $this->cnss_number,
            'ifu' => $this->ifu,
            //'cnss_number' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->cnss_number),
            //'ifu' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->ifu),
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'marital_status' => $this->marital_status,
            'sex' => $this->sex,
            'address' => $this->address,
            'seniority' => $this->seniority ? Carbon::parse($this->seniority)->format('Y-m-d') : null,
            'picture_path' => $this->picture_path,
            'nationality' => $this->nationality,
            'contact_person' => $this->contact_person,
            'active' => $this->active,
            'system_access' => $this->system_access,
            'birthday' => $this->birthday ? Carbon::parse($this->birthday)->format('Y-m-d') : null,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->format('Y-m-d H:i:s') : null,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
