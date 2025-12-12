<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inventory_id' => 'required|exists:inventories,id',
        ];
    }

    public function messages()
    {
        return [
            'inventory_id.required' => 'L\'inventaire est obligatoire.',
            'inventory_id.exists' => 'Cet inventaire n\'existe pas.',
        ];
    }
}