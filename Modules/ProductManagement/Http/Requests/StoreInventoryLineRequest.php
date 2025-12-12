<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Product;

class StoreInventoryLineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    protected function prepareForValidation()
    {
        if ($this->filled('product_uuid')) {
            $this->merge([
                'product_id' => Product::where('uuid', $this->product_uuid)->value('id'),
            ]);
        }
    }


    public function rules(): array
    {
        return [
            'product_id'         => 'required|exists:products,id',
            'physical_quantity'  => 'required|numeric|min:0',
            'comment'            => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Le produit est obligatoire.',
            'product_id.exists'   => 'Ce produit n’existe pas.',
            'physical_quantity.required' => 'La quantité physique est obligatoire.',
            'physical_quantity.numeric'  => 'La quantité doit être un nombre.',
        ];
    }
}