<?php

namespace Modules\AdministrativeManagement\Transformers\MailAssignment;

use Illuminate\Http\Resources\Json\JsonResource;

class MailAssignmentResource extends JsonResource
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
