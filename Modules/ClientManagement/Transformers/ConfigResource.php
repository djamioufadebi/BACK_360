<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Transformers\WalletResource;

class ConfigResource extends JsonResource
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
            'name' => $this->name,
            'settings' => $this->settings,
            'wallets' => WalletResource::collection($this->whenLoaded('wallets')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
