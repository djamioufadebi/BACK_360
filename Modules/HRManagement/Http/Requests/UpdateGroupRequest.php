<?php

namespace Modules\HRManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|unique:groups,name',
            'description' => 'nullable|string'
        ];
    }

    public function messages(): array
    {

        return [
            'name.string' => 'Le nom du groupe doit être une chaîne de caractères.',
            'name.max' => 'Le nom du groupe ne peut pas dépasser 100 caractères.',
            'name.unique' => 'Un groupe avec ce nom existe déjà.',
            'description.string' => 'La description doit être une chaîne de caractères.'
        ];

    }
}
