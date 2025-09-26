<?php

namespace Modules\ProductManagement\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProcessingStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de l\'étape est obligatoire.',
            'name.string' => 'Le nom de l\'étape doit être une chaîne de caractères.',
            'name.max' => 'Le nom de l\'étape ne doit pas dépasser 255 caractères.',
            'order.integer' => 'L\'ordre de l\'étape doit être un entier.',
            'order.min' => 'L\'ordre de l\'étape doit être au moins 1.',
        ];
    }
}