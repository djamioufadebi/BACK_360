<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscussionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['exists:employees,id'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Le titre de la discussion est requis.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employee_ids.required' => 'Au moins un employé doit être sélectionné.',
            'employee_ids.*.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }
}
