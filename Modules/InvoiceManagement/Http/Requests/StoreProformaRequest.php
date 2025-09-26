<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Product;

class StoreProformaRequest extends FormRequest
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
            'last_name' => 'nullable|string|min:3|max:40',
            'first_name' => 'nullable|string|min:3|max:100',
            'email' => 'required|email',
            'phone' => 'nullable',
            'notes' => 'nullable',
            'subject' => 'nullable',
            'condition_payment' => 'nullable',
            'discount' => 'nullable|numeric|min:0',
            'taib' => 'nullable|numeric|min:0',
            'delivery_cost' => 'nullable|numeric|min:0',
            'country' => 'required|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0',
            'products.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'L\'adresse mail doit être valide.',

            'last_name.min' => 'Le nom doit contenir au moins :min caractères.',
            'last_name.max' => 'Le nom doit contenir au plus :max caractères.',
            'last_name.string' => 'Le nom doit être une chaine de caractères.',

            'first_name.min' => 'Le nom doit contenir au moins :min caractères.',
            'first_name.max' => 'Le nom doit contenir au plus :max caractères.',
            'first_name.string' => 'Le prénom doit être une chaine de caractères.',

            'country.required' => 'Le pays est obligatoire.',
            'country.string' => 'Le code pays est une chaine de caractères.',
            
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
