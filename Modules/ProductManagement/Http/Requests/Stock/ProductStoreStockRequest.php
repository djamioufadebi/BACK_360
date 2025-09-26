<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Entities\Store;

class ProductStoreStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $products = $this->input('products');

        if (is_array($products)) {
            $transformed_products = [];
            foreach ($products as $key => $product_detail) {
                $product_uuid = $product_detail['product_id'] ?? null; 

                if ($product_uuid) {
                    $product = Product::where('uuid', $product_uuid)->first();
                    if ($product) {
                        $product_detail['product_id'] = $product->id;
                    } 
                }
                $transformed_products[$key] = $product_detail; 
            }
            $this->merge(['products' => $transformed_products]);
        }
    }

    public function rules(): array
    {
        return [
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'products.*.quantity' => ['required', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
           
            'products.required' => 'La liste des produits est requise.',
            'products.array' => 'Les produits doivent être un tableau.',
            'products.min' => 'Vous devez spécifier au moins un produit.',
            'products.*.product_id.required' => 'L\'identifiant du produit est requis pour chaque article.',
            'products.*.product_id.integer' => 'L\'identifiant du produit doit être un entier.',
            'products.*.product_id.exists' => 'Un des produits spécifiés n\'existe pas.',
            'products.*.quantity.required' => 'La quantité est requise pour chaque produit.',
            'products.*.quantity.min' => 'La quantité doit être un nombre positif ou nul.',
  
        ];
    }
}