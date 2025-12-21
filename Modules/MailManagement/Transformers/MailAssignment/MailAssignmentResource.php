<?php

namespace Modules\MailManagement\Transformers\MailAssignment;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\MailManagement\Enums\MailAssignmentPriority;
use Modules\HRManagement\Transformers\Group\GroupResource;
use Modules\MailManagement\Transformers\MailTreatmentResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\HRManagement\Transformers\Department\DepartmentResource;

class MailAssignmentResource extends JsonResource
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
            'mail_id' => $this->mail_id,
            'priority' => $this->priority,
            'instructions' => $this->instructions,
            'status' => $this->status,
            'priority_label' => MailAssignmentPriority::getLabel($this->priority),
            'deadline' => $this->deadline?->format('Y-m-d H:i:s'),
            'delay_hours' => $this->delay_hours,
            // temps restant
            // le temps restant pour traiter le courrier après la date de clôturation de traitement, en fonction du délai de traitement de l'affectation
            'remaining_processing_time' => $this->remaining_processing_time,
            'is_overdue' => $this->remaining_processing_time['is_overdue'] ?? false,
            'remarks' => $this->remarks,
            'action' => $this->action,
            
            'mail' => new MailItemResource($this->whenLoaded('mailItem')),
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            'departments' => DepartmentResource::collection($this->whenLoaded('departments')),
            'groups' => GroupResource::collection($this->whenLoaded('groups')),
            'treatments' => MailTreatmentResource::collection($this->whenLoaded('treatments')),
            'parent_id' => $this->parent_id,
            'parent' => new MailAssignmentResource($this->whenLoaded('parent')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
