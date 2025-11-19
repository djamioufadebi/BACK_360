<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientTypeProspectResource extends JsonResource
{
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
