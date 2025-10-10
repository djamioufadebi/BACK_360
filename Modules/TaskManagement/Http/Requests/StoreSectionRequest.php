<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'order' => 'nullable|min:0',
            'is_completion_section' => 'nullable|boolean',
            'status' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la section est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'order.min' => 'L\'ordre doit être un entier positif.',
            'is_completion_section.boolean' => 'L\'actif doit être un booléen.',
            'status.string' => 'Le statut doit être une chaîne de caractères.',
            'is_active.boolean' => 'L\'actif doit être un booléen.',
        ];
    }
}