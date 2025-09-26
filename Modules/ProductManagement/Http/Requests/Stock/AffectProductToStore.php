<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AffectProductToStore extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'produit_id' => [
                'required',
                'exists:produits,id',
                Rule::unique('product_store')->where(function ($query) {
                    return $query->where('store_id', $this->route('store')->id);
                }),
            ],
            'stock' => 'required|decimal|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.unique' => 'Ce produit est déjà associé à ce magasin.',
            'product_id.exists' => 'Le produit sélectionné n\'existe pas.',
        ];
    }
}