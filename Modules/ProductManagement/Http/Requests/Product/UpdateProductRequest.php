<?php

namespace Modules\ProductManagement\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $processed_caracteristics = $this->caracteristics;
        if ($this->has('caracteristics')) {
            $processed_caracteristics = [];
            foreach ($this->caracteristics as $carac) {
                // Si la caractéristique est une chaîne de caractères 
                // on la décode en JSON.
                if (is_string($carac)) {
                    $decoded = json_decode($carac, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $processed_caracteristics[] = $decoded;
                    }
                }
                // Si c'est déjà un tableau on l'ajoute directement.
                else if (is_array($carac)) {
                    $processed_caracteristics[] = $carac;
                }
            }
        }
    
        $this->merge([
            'caracteristics' => $processed_caracteristics,
            'is_highlighted_product' => filter_var($this->is_highlighted_product, FILTER_VALIDATE_BOOLEAN),
            'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
            'is_customizable' => filter_var($this->is_customizable, FILTER_VALIDATE_BOOLEAN),
            'is_in_catalog' => filter_var($this->is_in_catalog, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');
        // Si $product est null (par exemple, pendant la génération de documentation),
        // $ignoreId sera null, ce qui est géré correctement par Rule::unique()->ignore().
        $ignore_id = $product ? $product->id : null;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:250',
                Rule::unique('products')->ignore($ignore_id),
            ],

            'category_id' => 'required',

            'description' => 'required|string|min:2',

            'price' => 'required|numeric|min:1',

            'partner_price' => 'required|numeric|min:1',

            'config_code.max' => 'Le code de configuration doit contenir au plus 20 caractères.',
            'config_code' => 'Le code de configuration est obligatoire',

            'caracteristics' => 'nullable|array',
            'caracteristics.*.label' => 'required|string|max:200',
            'caracteristics.*.type_label' => 'required|string|max:50',
            'caracteristics.*.value' => 'nullable',
            'caracteristics.*.uuid' => 'nullable|string|exists:other_caracteristics,uuid',

            'tags' => 'nullable|array',
            'tags.*' => 'string',

            'image' => 'nullable',

            'meta_title' => 'nullable|string',

            'meta_description' => 'nullable|string',

            'is_highlighted_product' => 'required|boolean',
            'is_active' => 'required|boolean',
            'is_customizable' => 'required|boolean',
            'is_in_catalog' => 'nullable|boolean',

            'config_code' => 'required|max:20',

            'location' => 'nullable',

            'additional_images' => 'nullable|array',
        ];
    }

    /**
     * messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.max' => 'Le nom doit contenir au plus 250 caractères.',
            'name.string' => 'Le nom doit être une chaine de caractères.',
            'name.unique' => 'Le nom de ce produit est déjà utilisé.',

            'category_id.required' => 'La catégorie du produit est obligatoire.',

            'description.required' => 'La description est obligatoire.',
            'description.string' => 'Le nom doit être une chaine de caractères.',
            'description.min' => 'La description doit contenir au moins 2 caractères.',

            'price.required' => 'Le prix standard est obligatoire.',
            'price.numeric' => 'Le prix standard doit être un nombre.',
            'price.min' => 'Le prix doit commencer par au moins par 1.',

            'partner_price.required' => 'Le prix de gros est obligatoire.',
            'partner_price.numeric' => 'Le prix de gros doit être un nombre.',
            'partner_price.min' => 'Le prix de gros doit commencer par au moins par 1.',

            'config_code.max' => 'Le code de configuration doit contenir au plus 20 caractères.',
            'config_code.required' => 'Le code de configuration est obligatoire',

            'caracteristics.*.uuid.exists' => 'L\'id de la caractéristique est invalide.',
            'caracteristics.*.label.required' => 'Le libellé de la caractéristique est obligatoire.',
            'caracteristics.*.type_label.required' => 'Le type du libellé de la caractéristique est obligatoire.',

            'tags.array' => 'Les étiquettes doivent être fournies sous forme de tableau.',
            'tags.*.string' => 'Chaque étiquette doit être une chaîne de caractères (UUID ou nom).',

            'additional_images.array' => 'Les images doivent être envoyées sous forme de tableau.',
            'additional_images.*.max' => 'La taille de l\'image ne doit pas dépasser 10 Mo.',

        ];
    }
}
