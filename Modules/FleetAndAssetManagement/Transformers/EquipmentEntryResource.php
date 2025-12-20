<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\FleetAndAssetManagement\Enums\EquipmentEntryStatus;
use Modules\FleetAndAssetManagement\Transformers\EquipmentEntryLineResource;

class EquipmentEntryResource extends JsonResource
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
            'entry_date' => $this->entry_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'status_label' => EquipmentEntryStatus::getLabel($this->status),
            'comment' => $this->comment,
            'validated_at' => $this->validated_at?->format('Y-m-d H:i:s'),
            'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),
            'rejected_at' => $this->rejected_at?->format('Y-m-d H:i:s'),
            'executed_at' => $this->executed_at?->format('Y-m-d H:i:s'),
            'rejected_reason' => $this->rejected_reason,
            'store' => StoreResource::make($this->whenLoaded('store')),
            'lines' => EquipmentEntryLineResource::collection($this->whenLoaded('lines')),
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'validator' => new UserResource($this->whenLoaded('validator')),
            'approver' => new UserResource($this->whenLoaded('approver')),
            'rejected_by' => new UserResource($this->whenLoaded('rejected_by')),
            'executed_by' => new UserResource($this->whenLoaded('executed_by')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
