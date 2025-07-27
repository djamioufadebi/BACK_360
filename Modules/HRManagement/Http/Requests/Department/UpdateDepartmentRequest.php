<?php

namespace Modules\HRManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:departments,name,' . $this->department->id,
            'description' => 'nullable|string',
            'department_manager' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du département est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'name.unique' => 'Ce nom de département est déjà utilisé.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'department_manager.string' => 'Le gestionnaire doit être une chaîne de caractères.',
            'department_manager.max' => 'Le nom du gestionnaire ne doit pas dépasser 100 caractères.',
        ];
    }
}
