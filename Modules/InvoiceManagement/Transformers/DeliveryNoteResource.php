<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\OrderManagement\Transformers\OrderResource;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Transformers\ProductResource;

class DeliveryNoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $products_data = is_array($this->data) ? $this->data : json_decode($this->data, true) ?? [];
        $products_with_details = collect($products_data)->map(function ($product_item) {
            $product = Product::find($product_item['product_id']);

            if ($product) {
                return [
                    'quantity' => $product_item['quantity'],
                    'product' => new ProductResource($product),
                ];
            }
            // Si le produit n'est pas trouvé, on retourne l'élément original
            return $product_item;
        });

        return [
            'uuid' => $this->uuid,
            'num_delivery_note' => $this->num_delivery_note,
            'delivery_note_date' => $this->delivery_note_date?->format('Y-m-d H:i:s'),
            // 'order' => new OrderResource($this->whenLoaded('order')),
            'client' => new ContactResource($this->whenLoaded('client')),
            'year' => $this->year,
            'number' => $this->number,
            'data' => $products_with_details,
            'comment' => $this->comment,
            'country' => $this->country,
            'transporter' => $this->transporter,
            'receiver' => $this->receiver,
            'is_invoiced' => $this->is_invoiced,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
