<?php

namespace Modules\ProductManagement\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ProductManagement\Entities\Category;

class UpdateCategoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $parent_id_from_request = $this->input('parent_id');

        if ($parent_id_from_request !== null && is_string($parent_id_from_request)) {

            $category = Category::where('uuid', $parent_id_from_request)->first();
            if ($category) {
                $this->merge([
                    'parent_id' => $category->id,
                ]);
            } else {
                $this->merge([
                    'parent_id' => 0,
                ]);
            }
        }
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $ignore_id = $category ? $category->id : null;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:250',
                Rule::unique('categories')->ignore($ignore_id),
            ],
            'description' => 'required|string',
            'product_type' => 'required|string',
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($ignore_id) {
                    if ($value === null) {
                        return;
                    }

                    if ((int) $value === $ignore_id) {
                        $fail('La catégorie ne peut pas être sa propre parente.');
                        return;
                    }

                    if ($this->checkIfIsCircular($value, $ignore_id)) {
                        $fail("Récursivité circulaire détectée.");
                    }
                },
            ],
            'image' => 'nullable',
            'icon' => 'nullable',
            'is_in_catalog' => 'nullable|boolean',

        ];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.max' => 'Le nom doit contenir au plus 250 caractères.',
            'name.string' => 'Le nom doit être une chaine de caractères.',
            'name.unique' => 'Le nom de cette catégorie est déjà utilisé.',

            'description.required' => 'La description est obligatoire.',
            'description.string' => 'Le nom doit être une chaine de caractères.',

            'product_type.required' => 'Le type de produit est obligatoire.',

            'parent_id.exists' => 'La catégorie parente sélectionnée est invalide.',

            'is_in_catalog' => 'nullable|boolean',

            'parent_id.exists' => 'La catégorie parente sélectionnée n\'est pas valide.',

        ];
    }

    private function checkIfIsCircular(?string $parent_uuid, string $current_uuid): bool
    {
        while ($parent_uuid) {
            if ($parent_uuid === $current_uuid) {
                return true;
            }

            $parent = Category::where('uuid', $parent_uuid)->first();
            if (!$parent) break;
            $parent_uuid = $parent->parent_id;
        }

        return false;
    }
}
