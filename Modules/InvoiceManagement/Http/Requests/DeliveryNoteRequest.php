<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Modules\OrderManagement\Entities\Order;
use Modules\MailManagement\Entities\Contact;
use Modules\ClientManagement\Entities\Client;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeliveryNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $client_id = Contact::where('uuid', $this->input('client_uuid'))->value('id');
        if (!$client_id) {
            throw new ModelNotFoundException("Client non trouvé");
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
        // Récupérer tous les uuids pour éviter plusieurs requêtes
        $product_uuids_to_find = [];
        // Collecter tous les UUIDs de produits uniques
        if (is_array($products)) {
            foreach ($products as $product_item) {
                $product_uuid = $product_item['product_uuid'] ?? null;
                if ($product_uuid) {
                    $product_uuids_to_find[] = $product_uuid;
                }
            }
        }

        // Charger tous les produits nécessaires en une seule requête
        $products_by_uuid = [];
        if (!empty($product_uuids_to_find)) {
            $products_by_uuid = Product::whereIn('uuid', array_unique($product_uuids_to_find))
                ->get()
                // organise les résultats de la collection en utilisant l'UUID comme clé
                ->keyBy('uuid');
        }

        // Transformer les produits en utilisant les produits chargés
        if (is_array($products)) {
            foreach ($products as $product_item) {
                $product_uuid = $product_item['product_uuid'] ?? null;

                if ($product_uuid && isset($products_by_uuid[$product_uuid])) {
                    $product_model = $products_by_uuid[$product_uuid];
                    $product_item['product_id'] = $product_model->id;
                }
                $transformed_products[] = $product_item;
            }
        }

        $this->merge([
            'products' => $transformed_products,
            'client_id' => $client_id,
            //'order_id' => $order_id
        ]);
    }

    public function rules(): array
    {
        return [
            'delivery_note_date' => 'required',
            'client_id' => 'required|integer|exists:contacts,id',
           // 'order_id' => 'nullable|integer|exists:orders,id',
            'comment' => 'nullable',
            'country' => 'required|string',
            'transporter' => 'nullable',
            'receiver' => 'nullable',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_note_date.required' => 'La date est obligatoire.',

            'client_id.required' => 'Le client est obligatoire.',
            'client_id.integer' => 'L\'identifiant du client doit être un identifiant valide.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',

            'country.required' => 'Le pays est obligatoire.',
            'country.string' => 'Le code pays est une chaine de caractères.',

            //'order_id.integer' => 'L\'identifiant de la commande doit être un identifiant valide.',
            //'order_id.exists' => 'La commande sélectionnée n\'existe pas.',

            'products.*.product_id.required' => 'Le produit est obligatoire.',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantity.numeric' => 'La quantité doit être un nombre.',
            'products.*.quantity.min' => 'La quantité doit être au moins de 0.'

        ];
    }
}
