<?php

namespace Modules\AccessManagement\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => 'required|string|max:255',
            //'name' => 'required|unique:roles|string',
            'guard_name' => 'nullable|string|max:10',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name', 
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Le rôle est obligatoire.',
            'label.max' => 'La désignation doit contenir au plus 255 caractères.',
            'label.max' => 'La désignation doit être une chaine caractères.',
            //'name.unique' => 'Le rôle est déjà utilisé.',
        ];
    }
}
