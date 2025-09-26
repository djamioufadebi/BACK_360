<?php

namespace Modules\ProductManagement\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Category;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $parent_id_from_request = $this->input('parent_id');

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_id_from_request !== null && is_string($parent_id_from_request)) {

            // Cherche la catégorie par son UUID
            $category = Category::where('uuid', $parent_id_from_request)->first();

            if ($category) {
                // Si la catégorie est trouvée
                $this->merge([
                    'parent_id' => $category->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'parent_id' => 0,
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:250|unique:categories',
            'description' => 'required|string',
            'product_type' => 'required|string',
            'is_in_catalog' => 'nullable|boolean',
            'image' => 'nullable|file|image|max:10240',
            'icon' => 'required|file|mimes:svg|max:10240',
            'parent_id' => 'nullable|integer|exists:categories,id',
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

            'image.file' => 'Le champ icône doit être un fichier.',
            'image.image' => 'Le fichier doit être une image valide (jpeg, png, bmp, gif, svg, webp).',
            'image.max' => 'L\'image ne doit pas dépasser :max kilo-octets (Ko) ou 10 Mo.',

            'icon.required' => 'L\'icône est obligatoire.',
            'icon.file' => 'Le champ icône doit être un fichier.',
            'icon.mimes' => 'L\'icône doit être un fichier SVG.', 
            'icon.max' => 'La taille de l\'icône ne doit pas dépasser :max kilo-octets (Ko) ou 10 Mo.',

            'parent_id.exists' => 'La catégorie parente sélectionnée n\'est pas valide.',

        ];
    }
}
