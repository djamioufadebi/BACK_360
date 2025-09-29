<?php

namespace Modules\InvoiceManagement\Transformers;

use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\InvoiceManagement\Enums\PaymentMethods;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\OrderManagement\Transformers\OrderResource;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\ProductManagement\Transformers\ProductResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;

class InvoiceResource extends JsonResource
{

    public function toArray($request)
    {
        $products_data = is_array($this->data) ? $this->data : json_decode($this->data, true) ?? [];

        $products_with_details = collect($products_data)->map(function ($product_item) {

            $product = Product::find($product_item['product_id']);

            if ($product) {
                $quantity = $product_item['quantity'] ?? 0;
                $unit_price = $product_item['unit_price'] ?? 0;

                return [
                    'quantity' => $quantity,
                    'unit_price' => $unit_price,
                    'product' => new ProductResource($product),
                ];
            }

            return $product_item;
        })->filter()->values()->all();


        return [
            'uuid' => $this->uuid,
            'num_invoice' => $this->num_invoice,
            'invoice_date' => $this->invoice_date?->format('Y-m-d H:i:s'),
            'year' => $this->year,
            'number' => $this->number,
            'total_amount_ht' => round($this->total_amount_ht, 2),
            'amount_received_from_client' => round($this->amount_received_from_client),
            'taxe_amount' => round($this->taxe_amount),
            'total_amount_ttc' => round($this->total_amount_ttc),
            'payment_method' => PaymentMethods::getLabel($this->payment_method),
            'discount' => round($this->discount, 2),
            'subject' => $this->subject,
            'sold_out_date' => $this->sold_out_date?->format('Y-m-d H:i:s'),
            'is_sold_out' => $this->is_sold_out,
            'data' => [
                'products' => $products_with_details,
            ],
            'aib_amount' => round($this->aib_amount, 2),
            'taib' => $this->taib,
            'bl_code' => $this->bl_code,
            'register_at' =>  $this->register_at?->format('Y-m-d H:i:s'),
            'canceled_at' => $this->canceled_at?->format('Y-m-d H:i:s'),
            'country' => $this->country,
            'note' => $this->note,
            'is_avoir' => $this->is_avoir,
            'is_normalize' => $this->is_normalize,
            'is_archived' => $this->is_archived,
            // 'order' => new OrderResource($this->whenLoaded('order')),
            'client' => new ContactResource($this->whenLoaded('client')),
            //'contact' => new ContactResource($this->whenLoaded('contact')),
            'cash_box' => new CashBoxResource($this->whenLoaded('cash_box')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'emecef_detail' => new InvoiceEmecefResource($this->whenLoaded('emecef_detail')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
