<?php

namespace Modules\AbsenceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceTypeListResource extends JsonResource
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
            'justify_required'      => (bool) $this->justify_required,
            'default_duration_days' => $this->default_duration_days,
            'max_days_per_request'  => $this->max_days_per_request,
            'max_days_per_year'     => $this->max_days_per_year,
            'attachments_natures'   => $this->when($this->attachments_natures, $this->attachments_natures),
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
