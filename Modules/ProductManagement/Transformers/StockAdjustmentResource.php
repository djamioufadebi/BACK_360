<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Enums\StockAdjustmentReasons;

class StockAdjustmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // Tableau pour stocker les produits avec leurs détails complets
        $detailed_products = [];

        foreach ($this->data as $item) {
            $product = Product::with(['category', 'tags', 'caracteristics', 'documents'])
                              ->find($item['product_id']);

            if ($product) {
                // Crée une instance de votre ProductResource pour formater les détails
                $product_resource = new ProductResource($product);
                
                // Fusionne les détails du produit avec la quantité spécifique à l'ajustement
                $detailed_products[] = array_merge(
                    $product_resource->toArray($request),
                    [
                        // Ajoute la quantité ou la nouvelle quantité de l'ajustement
                        'quantity' => $item['quantity'] ?? null,
                        'new_quantity' => $item['new_quantity'] ?? null,
                    ]
                );
            }
        }
        
        return [
            'uuid' => $this->uuid,
            'reference' => $this->reference,
            'adjustment_date' => $this->adjustment_date ? $this->adjustment_date->format('Y-m-d') : null,
            'observations' => $this->observations,
            'reason' => StockAdjustmentReasons::getLabel($this->reason),
            'products' => $detailed_products,
            'store' => new StoreResource($this->whenLoaded('store')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
