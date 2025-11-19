<?php

namespace Modules\ClientManagement\Transformers;

use Modules\ClientManagement\Entities\Client;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class SegmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $clients_data = $this->clients_concerned;

        if (isset($clients_data) && is_array($clients_data)) {
            $clients = Client::whereIn('id', $clients_data)->get();

            $clients_with_details = $clients->map(function ($client) {
                return new ClientResource($client);
            })->toArray();

            $clients_data = $clients_with_details;
        }

        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'clients_concerned' => $clients_data,
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'updated_by' => new EmployeeResource($this->whenLoaded('editor')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
