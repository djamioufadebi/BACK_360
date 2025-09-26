<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\InvoiceManagement\Enums\PaymentMethods;

class CashBoxOperationResource extends JsonResource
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
            'description' => $this->description,
            'operation_date' => $this->operation_date?->format('Y-m-d H:i:s'),
            'amount' => round($this->amount),
            'type' => $this->type,
            'after_balance' => round($this->after_balance),
            'justify_document_path' => $this->justify_document_path,
            'payment_method' => PaymentMethods::getLabel($this->payment_method),
            'cash_box' => new CashBoxResource($this->whenLoaded('cashBox')),
            'operation_category' => new OperationCategoryResource($this->whenLoaded('operation_category')),
            'created_by' => new UserResource($this->whenLoaded('createdBy')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),

        ];
    
    }
}
