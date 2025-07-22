<?php

namespace Modules\AccessManagement\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;

class StorePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|unique:permissions|string|max:30',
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
