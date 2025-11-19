<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\OrderManagement\Transformers\OrderResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\InvoiceManagement\Transformers\ProformaResource;

class ClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'uuid' => $this->uuid,
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'email' => $this->email,
            'phone1' => $this->phone1,
            'phone2' => $this->phone2,
            'address' => $this->address,
            'ifu' => $this->ifu,
            'rccm' => $this->rccm,
            'country' => $this->country,
            'category' => $this->category === 'PERSON' ? 'PERSONNE PHYSIQUE' : 'ENTREPRISE',
            'status' => $this->status,
            'social_reason' => $this->social_reason,
            'type_client' => $this->type_client === 'STANDARD' ? 'STANDARD' : 'PARTENAIRE',
            'wallet' => new WalletResource($this->whenLoaded('wallet')),
            // 'configs' => ConfigResource::collection($this->whenLoaded('wallet', function () {
            //     return $this->wallet->configs;
            // })),
            'proformas' => ProformaResource::collection($this->whenLoaded('proformas')),
            //'orders' => OrderResource::collection($this->whenLoaded('orders')),
            //'delivery_notes' => OrderResource::collection($this->whenLoaded('delivery_notes')),
            'documents' => DocumentResource::collection($this->whenLoaded('documents')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];

        if ($this->category === 'ENTERPRISE') {
            $data['client_full_name'] = $this->social_reason ?? $this->first_name . ' ' . $this->last_name;
        } else {
            $data['client_full_name'] = $this->first_name . ' ' . $this->last_name;
        }

        return $data;
    }
}
