<?php

namespace Modules\AccessManagement\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $permission_id = $this->route('permission');

        return [
            'name' => 'required|string|max:30'.Rule::unique('permissions', 'name')->ignore($permission_id, 'uuid'),
            'guard_name' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'La permission est obligatoire.',
            'name.unique' => 'La permission est déjà utilisée.',
            'name.max' => 'Le nom doit contenir au plus 30 caractères.',
        ];
    }
}
