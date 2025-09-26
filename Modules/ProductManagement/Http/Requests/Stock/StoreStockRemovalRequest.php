<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Product;

class StoreStockRemovalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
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

        $this->merge(['products' => $transformed_products]);
    }

    public function rules(): array
    {
        return [
            'status' => 'string',
            'reason' => 'required',
            'receiver_uuid' => 'required',
            'type' => 'required|string|in:client,employee',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|min:0',
            'products.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'La raison de la sortie de stock est obligatoire',
            'receiver_uuid.required' => 'Le destinataire est obligatoire',
            'supplier.required' => 'Le fournisseur est obligatoire',
            'type.required' => 'Le destinataire est obligatoire.',
            'type.in' => 'Le type de destinataire doit être "client" ou "employee".',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantity.min' => 'La quantité doit être au moins de 0.',
            'products.*.unit_price.required' => 'Le prix unitaire du produit est obligatoire.',
            'products.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'products.*.unit_price.min' => 'Le prix unitaire doit être au moins de 0.',
        ];
    }
}
