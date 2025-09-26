<?php

namespace Modules\ProductManagement\Http\Requests\Tag;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ProductManagement\Entities\Tag;

class UpdateTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tag = $this->route('tag');
        $ignore_id = $tag ? $tag->id : null;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('tags')->ignore($ignore_id),
            ],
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