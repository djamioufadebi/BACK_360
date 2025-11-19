<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\InvoiceManagement\Enums\PaymentMethods;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ClientManagement\Transformers\WalletResource;

class WalletMovementResource extends JsonResource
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
            'movement_date' => $this->movement_date?->format('Y-m-d H:i:s'),
            'description' => $this->description,
            'amount' => $this->amount,
            'type' => $this->type === 'ENTRY' ? 'Entrée' : 'Sortie',
            'balance_after' => $this->balance_after,
            'payment_method' => PaymentMethods::getLabel($this->payment_method),
            'wallet' => new WalletResource($this->whenLoaded('wallet')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
