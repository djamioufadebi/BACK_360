<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Enums\StockAdjustmentReasons;

class StoreStockAdjustmentRequest extends FormRequest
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
            'observations' => 'required',
            'reason' => ['required', 'string', 'in:' . implode(',', StockAdjustmentReasons::keys())],
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => [
                'required_unless:reason,' . StockAdjustmentReasons::STOCK_RESET,
                'nullable',
                'numeric',
                'min:1'
            ],

            // `new_quantity` est requis, UNIQUEMENT si le motif est 'stock_reset'.
            // Il peut être null dans les autres cas.
            'products.*.new_quantity' => [
                'required_if:reason,' . StockAdjustmentReasons::STOCK_RESET,
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Le motif de l\'ajustement est obligatoire.',
            'reason.string' => 'Le motif doit être une chaîne de caractères.',
            'reason.in' => 'Le motif de l\'ajustement sélectionné est invalide.',

            'products.required' => 'Vous devez spécifier au moins un produit pour l\'ajustement.',
            'products.min' => 'Vous devez spécifier au moins un produit pour l\'ajustement.',

            'products.*.product_id.required' => 'L\'identifiant d\'un produit est obligatoire.',
            'products.*.product_id.exists' => 'L\'un des produits spécifiés n\'existe pas.',

            'products.*.quantity' => [
                'required_unless' => 'La quantité pour chaque produit est obligatoire.',
                'min' => 'La quantité pour chaque produit doit être au moins de :min.',
                'numeric' => 'La quantité d\'un produit doit être un nombre',
            ],
            'products.*.new_quantity' => [
                'required_if' => 'La nouvelle quantité pour chaque produit est obligatoire lorsque la raison est la réinitialisation de stock.',
                'min' => 'La nouvelle quantité pour chaque produit doit être au moins de :min.',
                'numeric' => 'La quantité d\'un produit doit être un nombre',
            ],

        ];
    }
}
