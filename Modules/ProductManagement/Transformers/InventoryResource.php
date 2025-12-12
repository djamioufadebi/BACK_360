<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class InventoryResource extends JsonResource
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
            'reference' => $this->reference, 
            'title' => $this->title, 
            'inventory_date' => $this->inventory_date, 
            'status' => $this->status, 
            'status_label' => $this->statusLabel(), 
            'total_lines' => $this->lines->count(),
            'differences_count' => $this->lines->where('difference', '!=', 0)->count(),
            'started_at' => $this->started_at, 
            'validated_at' => $this->validated_at,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'items' => InventoryLineResource::collection($this->whenLoaded('lines')),
        ];
    }
}
