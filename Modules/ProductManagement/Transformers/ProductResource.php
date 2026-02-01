<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FileManagement\Transformers\DocumentResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $image_type_prefix = 'image/';
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'reference' => $this->reference,
            'ugs' => $this->ugs,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'slug' => $this->slug,
            'group_tax' => $this->group_tax,
            'description' => $this->description,
            'image_path' => $this->image_path,
            'price' => $this->price,
            'stock_alert' => $this->stock_alert,
            'partner_price' => $this->partner_price,
            'is_highlighted_product' => $this->is_highlighted_product,
            'is_customizable' => $this->is_customizable,
            'is_active' => $this->is_active,
            'is_in_catalog' => $this->is_in_catalog,
            'config_code' => $this->config_code,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'location' => $this->location,
            'caracteristics' => OtherCaracteristicResource::collection($this->whenLoaded('caracteristics')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'additional_images' => DocumentResource::collection(
                $this->whenLoaded('documents', function () use ($image_type_prefix) {
                    return $this->documents->filter(function ($document) use ($image_type_prefix) {
                        // Filtre les documents dont le 'document_type' commence par 'image/'
                        return str_starts_with($document->document_type, $image_type_prefix);
                    });
                })
            ),

        ];
    }
}
