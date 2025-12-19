<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;

class UpdateEquipmentTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->filled('properties_category_uuid')) {
            $type = PropertiesCategory::where('uuid', $this->input('properties_category_uuid'))->first();
            $this->merge(['properties_category_id' => $type?->id]);
        }
    }

    public function rules(): array
    {
         $equipmentType = $this->route('equipment_type');
        $ignore_id = $equipmentType ? $equipmentType->id : null;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('equipment_types')->ignore($ignore_id),
            ],
            'description' => 'nullable|string|max:255',
            'characteristic' => 'nullable',
            'is_active' => 'nullable|boolean',
            'properties_category_id' => 'required|exists:properties_categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom est deja utilisé.',
            'description.max' => 'La description ne peut pas contenir plus de 255 caractères.',
            'characteristic.max' => 'Les caractéristiques ne peuvent pas contenir plus de 255 caractères.',
            'properties_category_id.required' => 'La catégorie est obligatoire.',
            'properties_category_id.exists' => 'La catégorie n\'existe pas.',
        ];
    }
}