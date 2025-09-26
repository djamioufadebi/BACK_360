<?php

namespace Modules\ProductManagement\Http\Requests\Tag;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100|unique:tags'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.max' => 'Le nom doit contenir au plus 100 caractères.',
            'name.string' => 'Le nom doit être une chaine de caractères.',
            'name.unique' => 'Le nom de cette étiquette est déjà utilisé.'
        ];
    }
}