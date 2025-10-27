<?php

namespace Modules\MailManagement\Transformers\Basket;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;

class BasketResource extends JsonResource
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
            'uuid'        => $this->uuid,
            'code'        => $this->code,
            'label'       => $this->label,
            'description' => $this->description,
            'color'       => $this->color,
            'icon'        => $this->icon,
            'type'        => $this->type,
            'owner_id'    => $this->owner_id,
            'scope'       => $this->scope,
            'filter_mode' => $this->filter_mode,
            'is_active'   => (bool) $this->is_active,
            'order_index' => $this->order_index,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];

        $withCounts = $request->boolean('with_counts', false);
        $withItems  = $request->boolean('with_items',  false);

        if ($withCounts && !is_null($this->getAttribute('_count'))) {
            $data['count'] = (int) $this->getAttribute('_count');
        }

        if ($withItems) {
            $items = collect($this->getAttribute('_items') ?: []);
            $data['items'] = MailItemResource::collection($items);

            if ($withCounts && !is_null($this->getAttribute('_count'))) {
                $data['has_more_items'] = (int) $this->getAttribute('_count') > $items->count();
            }
        }

        return $data;
    }
}
