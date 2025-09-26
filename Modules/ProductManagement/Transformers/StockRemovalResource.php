<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class StockRemovalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $client_resource = new ClientResource($this->whenLoaded('receiver'));
        $employee_resource = new EmployeeResource($this->whenLoaded('receiver'));

        return [
            'uuid' => $this->uuid,
            'reference' => $this->reference,
            'removal_date' => $this->removal_date,
            'reason' => $this->reason,
            'receiver' => $this->whenLoaded('receiver', function () use ($client_resource, $employee_resource) {
                if ($this->receiver_type === 'Modules\ClientManagement\Entities\Client') {
                    return $client_resource;
                }
                
                if ($this->receiver_type === 'Modules\HRManagement\Entities\Employee') {
                    return $employee_resource;
                }

                return null;
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'stock_removal_details' => StockRemovalDetailResource::collection($this->whenLoaded('stock_removal_details'))
        ];
    }
}
