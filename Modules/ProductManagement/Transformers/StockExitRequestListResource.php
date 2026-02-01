<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\ProductManagement\Enums\StockExitRequestStatus;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class StockExitRequestListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'reference' => $this->reference,
            'reason' => $this->reason,
            'beneficiary' => new EmployeeResource($this->beneficiary),
            'beneficiary_name' => $this->beneficiary_name,
            'store_id' => $this->store_id,
            'destination_site_id' => $this->destination_site_id,
            'other_destination' => $this->destination,
            'observations' => $this->observations,
            'project_code' => $this->project_code,
            'decision' => $this->decision,
            'approved_at' => $this->approved_at,
            'rejected_at' => $this->rejected_at,
            'approved_by' => $this->approved_by,
            'rejected_by' => $this->rejected_by,
            'status' => $this->status,
            'status_label' => StockExitRequestStatus::getLabel($this->status),
            'rejection_reason' => $this->rejection_reason,
            'parent_request' => $this->whenLoaded('parentRequest') ? new StockExitRequestResource($this->whenLoaded('parentRequest')) : null,
        ];
    }
}
