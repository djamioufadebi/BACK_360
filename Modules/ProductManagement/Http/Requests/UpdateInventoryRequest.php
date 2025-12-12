<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Store;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

     protected function prepareForValidation()
    {
        if ($this->filled('store_uuid')) {
            $this->merge([
                'store_id' => Store::where('uuid', $this->store_uuid)->value('id'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable',
            'started_at' => 'nullable',
            'completed_at' => 'nullable',
            'validated_at' => 'nullable',
            'inventory_date' => 'nullable',
            'status'=> 'nullable',
            'store_id' => 'required|exists:stores,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de l’inventaire est obligatoire.',
            'inventory_date.required' => 'La date d’inventaire est obligatoire.',
            'store_id.required' => 'Le magasin est obligatoire.',
            'store_id.exists' => 'Ce magasin n’existe pas.',
        ];
    }
}