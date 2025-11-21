<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipmentTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
             'name'=>'required|unique:equipment_types,name|max:255',
             'description'=>'nullable|string|max:255',
             'characteristic'=>'nullable',
             'is_active'=>'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom est deja utilisé.',
            'description.max' => 'La description ne peut pas contenir plus de 255 caractères.',
            'characteristic.max' => 'Les caractéristiques ne peuvent pas contenir plus de 255 caractères.',
        ];
    }
}