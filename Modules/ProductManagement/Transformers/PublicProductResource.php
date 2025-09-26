<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FileManagement\Transformers\DocumentResource;

class PublicProductResource extends JsonResource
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

        // Récupérer l'utilisateur authentifié
        $user = Auth::guard('api')->user();
        $price = (int) $this->price;

        if ($user) {
            $client_type = $user?->target?->type_client ?? null;

            if ($client_type === 'PARTNER') {
                $price = (int) $this->partner_price;
            }
        }

        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'reference' => $this->reference,
            'ugs' => $this->ugs,
            'group_tax' => $this->group_tax,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'slug' => $this->slug,
            'description' => $this->description,
            'image_path' => $this->image_path,
            'price' => $price,
            'is_highlighted_product' => $this->is_highlighted_product,
            'is_customizable' => $this->is_customizable,
            'is_active' => $this->is_active,
            'config_code' => $this->config_code,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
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
            // Faire la somme du stock d'un produit dans les magasins disponibles 
            'is_in_stock' => $this->whenLoaded('stores', fn() => $this->stores->sum('pivot.stock') > 0),

        ];
    }
}
