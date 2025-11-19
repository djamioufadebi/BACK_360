<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Enums\ProspectingClientTypes;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class ProspectingResource extends JsonResource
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
            'prospect_date' => $this->prospect_date?->format('Y-m-d H:i:s'),
            'client_type' => ProspectingClientTypes::getLabel($this->client_type),
            'company_name' => $this->company_name,
            'company_ifu' => $this->company_ifu,
            'company_phone' => $this->company_phone,
            'company_email' => $this->company_email,
            'company_address' => $this->company_address,
            'activity_sector' => $this->activity_sector,
            'representative_last_name' => $this->representative_last_name,
            'representative_first_name' => $this->representative_first_name,
            'representative_phone' => $this->representative_phone,
            'discussed_topics' => $this->discussed_topics,
            'conclusion' => $this->conclusion,
            'follow_up' => $this->follow_up,
            'follow_up_date' => $this->follow_up_date?->format('Y-m-d H:i:s'),
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'updated_by' => new EmployeeResource($this->whenLoaded('editor')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),

        ];
    }
}
