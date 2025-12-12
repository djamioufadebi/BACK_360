<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Enums\StockExitRequestStatus;

class StockExitRequestListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'reason' => $this->reason,
            'beneficiary_name' => $this->beneficiary_name,
            'project_code' => $this->project_code,
            'decision' => $this->decision,
            'destination' => $this->destination,
            'approved_at' => $this->approved_at,
            'rejected_at' => $this->rejected_at,
            'approved_by' => $this->approved_by,
            'rejected_by' => $this->rejected_by,
            'status' => $this->status,
            'status_label' => StockExitRequestStatus::getLabel($this->status),
            'rejection_reason' => $this->rejection_reason
        ];
    }
}
