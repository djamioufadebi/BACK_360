<?php

namespace Modules\HRManagement\Transformers\Employee;

use Carbon\Carbon;
use Modules\HRManagement\Enums\MaritalStatuses;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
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
            'matricule' => $this->matricule,
            'cnss_number' => $this->cnss_number,
            'ifu' => $this->ifu,
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'marital_status' => MaritalStatuses::getLabel($this->marital_status),
            'sex' => $this->sex,
            'address' => $this->address,
            'seniority' => $this->seniority?->format('Y-m-d H:i:s'),
            'picture_path' => $this->picture_path,
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'nationality' => $this->nationality,
            'contact_person' => $this->contact_person,
            'active' => $this->active,
            'system_access' => $this->system_access,
            'birthday' => $this->birthday?->format('Y-m-d H:i:s'),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'is_responsible' => $this->is_responsible,
            'user' => new UserResource($this->whenLoaded('user')),
            
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
