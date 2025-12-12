<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryLineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'physical_quantity' => 'required|numeric|min:0',
            'comment'           => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'physical_quantity.required' => 'La quantité physique est obligatoire.',
            'physical_quantity.numeric'  => 'La quantité doit être un nombre.',
        ];
    }
}