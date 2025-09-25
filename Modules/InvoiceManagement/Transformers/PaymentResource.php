<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\InvoiceManagement\Enums\PaymentMethods;

class PaymentResource extends JsonResource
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
            'payment_date' => $this->payment_date?->format('Y-m-d H:i:s'),
            'amount_paid' => round($this->amount_paid, 2),
            'payment_method' => PaymentMethods::getLabel($this->payment_method),
            'rest_to_pay' => round($this->rest_to_pay, 2),
            'invoice' => new InvoiceResource($this->whenLoaded('invoice')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
