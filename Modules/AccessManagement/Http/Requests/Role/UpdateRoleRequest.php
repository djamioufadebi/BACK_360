<?php

namespace Modules\AccessManagement\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => 'nullable|string|max:255',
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
            'guard_name.max' => 'Le nom de la garde doit contenir au plus 10 caractères.',
            'permissions.array' => 'Les permissions doivent être un tableau.',
            'permissions.*.string' => 'Chaque permission doit être une chaîne de caractères.',
            'permissions.*.exists' => 'Chaque permission doit exister dans la table des permissions.',

            // 'name.required' => 'Le rôle est obligatoire.',
            // 'name.unique' => 'Le rôle est déjà utilisé.',
            // 'name.max' => 'Le nom doit contenir au plus 30 caractères.',
        ];
    }
}
