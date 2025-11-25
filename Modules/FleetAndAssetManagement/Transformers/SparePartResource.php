<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;

class SparePartResource extends JsonResource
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
            'uuid'=>$this->uuid,
            'code'=>$this->code,
            'name'=>$this->name,
            'reference'=>$this->reference,
            'brand'=>$this->brand,
            'unit'=>$this->unit,
            'unit_price'=>$this->unit_price,
            'stock_quantity'=>$this->stock_quantity,
            'min_stock_alert'=>$this->min_stock_alert,
            'warehouse_location'=>$this->warehouse_location,
            'supplier_id'=>$this->supplier_id,
            'photo_url'=>$this->photo_url,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'supplier'=>new ContactResource($this->whenLoaded('supplier')),
            'site'=>new SiteResource($this->whenLoaded('site')),
            'created_by'=>new UserResource($this->whenLoaded('createdBy')),
            'updated_by'=>new UserResource($this->whenLoaded('updatedBy')),
        ];
    }
}
