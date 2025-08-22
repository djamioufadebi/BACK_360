<?php

namespace Modules\AdministrativeManagement\Transformers\MailHistory;

use Illuminate\Http\Resources\Json\JsonResource;

class MailHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
