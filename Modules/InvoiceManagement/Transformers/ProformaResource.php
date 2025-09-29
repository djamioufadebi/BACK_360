<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\InvoiceManagement\Enums\ProformaStatuses;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Transformers\ProductResource;

class ProformaResource extends JsonResource
{

    public function toArray($request)
    {
        $products_data = is_array($this->data) ? $this->data : json_decode($this->data, true) ?? [];

        // Mapper sur le tableau de produits pour inclure la relation
        $products_with_details = collect($products_data)->map(function ($product_item) {

            $product = Product::find($product_item['product_id']);

            // Si le produit existe, on fusionne les données originales avec la ressource du produit
            if ($product) {
                return [
                    'quantity' => $product_item['quantity'],
                    'unit_price' => $product_item['unit_price'],
                    'product' => new ProductResource($product),
                ];
            }
            // Si le produit n'est pas trouvé, on retourne l'élément original
            return $product_item;
        });

        return [
            'uuid' => $this->uuid,
            'num_proforma' => $this->num_proforma,
            'date_proforma' => $this->date_proforma?->format('Y-m-d H:i:s'),
            'status' => ProformaStatuses::getLabel($this->status),
            'total_amount_ht' => round($this->total_amount_ht, 2),
            'taxe_amount' => round($this->taxe_amount, 2),
            'total_amount_ttc' => round($this->total_amount_ttc, 2),
            'condition_payment' => $this->condition_payment,
            'notes' => $this->notes,
            'subject' => $this->subject,
            'country' => $this->country,
            'taib' => $this->taib,
            'aib_amount' => round($this->aib_amount, 2),
            'data' => $products_with_details,
            'client' => $this->whenLoaded('client', function () {
                return new ContactResource($this->client);
            }),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
