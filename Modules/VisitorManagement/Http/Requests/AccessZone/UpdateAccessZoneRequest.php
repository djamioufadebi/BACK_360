<?php

namespace Modules\VisitorManagement\Http\Requests\AccessZone;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;


class UpdateAccessZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $accessZone = $this->route('access_zone');
        $ignore_id = $accessZone ? $accessZone->id : null;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('access_zones')->ignore($ignore_id),
            ],
            'description' => 'nullable|string',
            'status' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.unique' => 'Le nom doit être unique',
            'description.string' => 'La description doit être une chaîne de caractères',
            ];
    }
}