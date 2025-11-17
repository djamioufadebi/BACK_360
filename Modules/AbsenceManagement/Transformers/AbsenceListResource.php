<?php

namespace Modules\AbsenceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AbsenceManagement\Enums\AbsenceStatus;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AbsenceManagement\Transformers\AbsenceTypeResource;

class AbsenceListResource extends JsonResource
{
    public function toArray($request): array
    {

        return [
            'uuid'  => $this->uuid,
            'employee' => $this->whenLoaded('employee', fn () => EmployeeResource::make($this->whenLoaded('employee'))),
            'type' => $this->whenLoaded('type', fn () => AbsenceTypeResource::make($this->whenLoaded('type'))),
            'start_date'   => $this->start_date?->format('Y-m-d'),
            'business_days'=> $this->business_days,
            'requested_days'=> $this->requested_days,
            'end_date'     => $this->end_date?->format('Y-m-d'),
            'return_date'   => $this->return_date?->format('Y-m-d'),
            'status'       => $this->status,
            'status_label' => AbsenceStatus::getLabel($this->status),
            'requested_at'        => $this->requested_at?->format('Y-m-d H:i:s'),
            'manager_approved_at' => $this->manager_approved_at?->format('Y-m-d H:i:s'),
            'hr_approved_at'      => $this->hr_approved_at?->format('Y-m-d H:i:s'),
            'rejected_at'         => $this->rejected_at?->format('Y-m-d H:i:s'),
            'canceled_at'         => $this->canceled_at?->format('Y-m-d H:i:s'),

        ];
    }
}
      
