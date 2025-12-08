<?php

namespace Modules\VisitorManagement\Http\Requests\AccessZone;

use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\AccessZone;
use Illuminate\Foundation\Http\FormRequest;

class StoreAccessZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:access_zones,name',
            'description' => 'nullable|string',
            'allowed_hours' => 'nullable|array',
            'status' => 'nullable',
            'is_active' => 'nullable',
            'is_disabled' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.unique' => 'Ce nom de zone d\'accès est deja utilisé',
        ];
    }

    
}