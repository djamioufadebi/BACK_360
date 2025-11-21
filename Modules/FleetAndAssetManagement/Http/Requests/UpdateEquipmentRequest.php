<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'description.max' => 'La description ne peut pas contenir plus de 255 caractères.',
            'characteristic.max' => 'Les caractéristiques ne peuvent pas contenir plus de 255 caractères.',
        ];
    }
}