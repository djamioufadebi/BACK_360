<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;

class StoreEquipmentTypeRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255|unique:equipment_types,name',
            'description' => 'nullable|string|max:1000',
            'characteristic' => 'nullable',
            'is_active' => 'nullable|boolean',
            'properties_category_id' => 'required|exists:properties_categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom est déjà utilisé.',
            'properties_category_id.required' => 'La catégorie est obligatoire.',
            'properties_category_id.exists' => 'La catégorie n\'existe pas.',
        ];
    }
}