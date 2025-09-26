<?php

namespace Modules\ProductManagement\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reference' => 'required|min:2|max:100|unique:stores,reference',
            'location' => 'nullable|min:3|max:200',
            'phone' => 'nullable',
            'country' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => 'La référence est obligatoire.',
            'reference.min' => 'La référence doit contenir au moins 2 caractères.',
            'reference.max' => 'La référence doit contenir au plus 100 caractères.',
            'reference.unique' => 'La référence de cette catégorie est déjà utilisée.',

            'location.min' => 'La localisation doit contenir au moins 3 caractères.',
            'location.max' => 'La localisation doit contenir au plus 200 caractères.',

            'country.required' => 'Le pays est obligatoire.',
            'country.string' => 'Le pays doit être une chaine de caractères.',
        ];
    }
}