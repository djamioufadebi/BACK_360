<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OperationCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_an_addition' => filter_var($this->is_an_addition, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('operation_categories', 'name')->ignore($this->uuid, 'uuid'),
            ],
            'is_an_addition' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.string' => 'Le nom de la catégorie doit être une chaîne de caractères.',
            'name.max' => 'Le nom de la catégorie ne doit pas dépasser 100 caractères.',
            'is_an_addition.required' => 'Le champ "is_an_addition" est obligatoire.',
            'is_an_addition.boolean' => 'Le champ "is_an_addition" doit être une valeur booléenne (true ou false).'
        ];
    }
}
