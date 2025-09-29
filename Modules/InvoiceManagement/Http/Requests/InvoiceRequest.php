<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Modules\OrderManagement\Entities\Order;
use Modules\MailManagement\Entities\Contact;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //$client_id = Client::where('uuid', $this->input('client_uuid'))->value('id');
        $client_id = Contact::where('uuid', $this->input('client_uuid'))->value('id');
        if (!$client_id) {
            throw new ModelNotFoundException("Client non trouvé");
        }
        $cash_box_id = CashBox::where('uuid', $this->input('cash_box_uuid'))->value('id');
        if (!$cash_box_id) {
            throw new ModelNotFoundException("Caisse non trouvée");
        }

        // $order_id = null;
        // if (!empty($this->input('order_uuid'))) {
        //     $order = Order::where('uuid', $this->input('order_uuid'))->first();
        //     if (!$order) {
        //         throw new ModelNotFoundException("Commande non trouvée");
        //     }
        //     $order_id = $order->id;
        // }

        $products = $this->input('products');
        $transformed_products = [];
        $product_uuids_to_find = [];

        if (is_array($products)) {
            // Collecter tous les UUIDs de produits uniques
            foreach ($products as $product_item) {
                if (isset($product_item['product_uuid'])) {
                    $product_uuids_to_find[] = $product_item['product_uuid'];
                }
            }

            // Charger tous les produits nécessaires en une seule requête optimisée
            $products_by_uuid = Product::whereIn('uuid', array_unique($product_uuids_to_find))
                ->get()
                ->keyBy('uuid');

            // Transformer les produits en utilisant les produits chargés
            foreach ($products as $product_item) {
                $product_uuid = $product_item['product_uuid'] ?? null;
                if ($product_uuid && isset($products_by_uuid[$product_uuid])) {
                    $product_model = $products_by_uuid[$product_uuid];
                    $product_item['product_id'] = $product_model->id;
                }
                $transformed_products[] = $product_item;
            }
        }

        // Fusionner les IDs convertis et les produits transformés dans la requête
        $this->merge([
            'products' => $transformed_products,
            'client_id' => $client_id,
            'cash_box_id' => $cash_box_id,
            //'order_id' => $order_id,
        ]);
    }


    public function rules(): array
    {
        return [
            'client_id' => 'required|integer|exists:contacts,id',
            //'client_id' => 'required|integer|exists:clients,id',
            'invoice_date' => 'required',
            'discount' => 'nullable|numeric|min:0',
            'subject' => 'nullable|max:255',
            'sold_out_date' => 'nullable',
            'products' => 'required|array|min:1',
            'amount_received_from_client' => 'nullable|numeric|min:0',
            'taib' => 'nullable|numeric|min:0',
            'cash_box_id' => 'required|integer|exists:cash_boxes,id',
            'bl_code' => 'nullable',
            'country' => 'required|string|max:5',
            'note' => 'nullable',
            'payment_method' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0',
            'products.*.unit_price' => 'required|numeric|min:0',
            'products.*.tax_rate' => 'nullable|numeric|min:0',
        ];
    }


    public function messages(): array
    {
        return [
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.integer' => 'Le client doit être un identifiant valide.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'invoice_date.required' => 'La date de la facture est obligatoire.',

            'cash_box_id.required' => 'La caisse est obligatoire.',
            'cash_box_id.integer' => 'La caisse doit être un identifiant valide.',
            'cash_box_id.exists' => 'La caisse sélectionnée n\'existe pas.',

            'country.required' => 'Le pays est obligatoire.',
            'country.string' => 'Le pays doit être une chaîne de caractères.',
            'country.max' => 'Le pays ne doit pas dépasser 5 caractères.',

            'products.*.product_id.required' => 'Le produit est obligatoire.',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantity.numeric' => 'La quantité doit être un nombre.',
            'products.*.quantity.min' => 'La quantité doit être au moins de 0.',
            'products.*.unit_price.required' => 'Le prix unitaire du produit est obligatoire.',
            'products.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'products.*.unit_price.min' => 'Le prix unitaire doit être au moins de 0.',
        ];
    }
}
