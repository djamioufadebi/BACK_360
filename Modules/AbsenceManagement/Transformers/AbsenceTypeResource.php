<?php

namespace Modules\AbsenceManagement\Transformers;

use Modules\AccessManagement\Transformers\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceTypeResource extends JsonResource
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
            'uuid'   => $this->uuid,
            'name'   => $this->name,
            'code'   => $this->code,
            'description' => $this->description,
            'requires_manager_approval' => (bool) $this->requires_manager_approval,
            'requires_hr_approval'      => (bool) $this->requires_hr_approval,
            'justification_policy'         => $this->justification_policy,             
            'justification_threshold_hours' => $this->justification_threshold_hours,
            'affects_leave_balance' => (bool) $this->affects_leave_balance,
            'allow_fraction'        => (bool) $this->allow_fraction,
            'exclude_weekends'      => (bool) $this->exclude_weekends,
            'exclude_holidays'      => (bool) $this->exclude_holidays,
            'requires_replacement'  => (bool) $this->requires_replacement,
            'justify_required'      => (bool) $this->justify_required,
            
            'default_duration_days' => $this->default_duration_days,
            'max_days_per_request'  => $this->max_days_per_request,
            'max_days_per_year'     => $this->max_days_per_year,

            'is_active' => (bool) $this->is_active,
            'metadata'  => $this->when($this->metadata, $this->metadata),
            'attachments_natures'   => $this->when($this->attachments_natures, $this->attachments_natures),

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
        ];
    }
}
