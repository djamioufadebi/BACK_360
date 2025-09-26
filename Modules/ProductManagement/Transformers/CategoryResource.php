<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Entities\Category;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $parent_uuid = null;
        $parent_slug = '';

        if ($this->parent_id) {
            $parent_category = Category::find($this->parent_id);
            if ($parent_category) {
                $parent_uuid = $parent_category->uuid;
                $parent_slug = $parent_category->slug;
            }
        }

        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            //'slug' => $this->slug,
            'description' => $this->description,
            'product_type' => $this->product_type,
            'image_path' => $this->image_path,
            'icon_path' => $this->icon_path,
            'processing_steps' => $this->processing_steps,
            'parent_id' => $parent_uuid,
            'is_in_catalog' => $this->is_in_catalog,
            'parent_slug' => $parent_slug,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'children' => CategoryResource::collection($this->whenLoaded('childrenRecursive')),
            'products' => ProductResource::collection($this->whenLoaded('products')),
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'uuid' => $this->parent->uuid,
                    'name' => $this->parent->name,
                    'slug' => $this->parent->slug,
                ];
            }),
        ];
    }
}
