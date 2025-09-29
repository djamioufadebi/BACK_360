<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\InvoiceManagement\Enums\PaymentMethods;
use Modules\MailManagement\Transformers\Contact\ContactResource;

class InvoiceListResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'num_invoice' => $this->num_invoice,
            'invoice_date' => $this->invoice_date?->format('Y-m-d H:i:s'),
            'total_amount_ht' => round($this->total_amount_ht, 2),
            'amount_received_from_client' => round($this->amount_received_from_client),
            'taxe_amount' => round($this->taxe_amount),
            'total_amount_ttc' => round($this->total_amount_ttc),
            'payment_method' => PaymentMethods::getLabel($this->payment_method),
            'is_sold_out' => $this->is_sold_out,
            'aib_amount' => round($this->aib_amount, 2),
            'taib' => $this->taib,
            'country' => $this->country,
            'is_avoir' => $this->is_avoir,
            'is_normalize' => $this->is_normalize,
            'is_archived' => $this->is_archived,
            'client' => new ContactResource($this->whenLoaded('client')),
        ];
    }
}
