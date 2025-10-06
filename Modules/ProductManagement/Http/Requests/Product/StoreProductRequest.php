<?php

namespace Modules\ProductManagement\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_highlighted_product' => filter_var($this->is_highlighted_product, FILTER_VALIDATE_BOOLEAN),
            'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
            'is_customizable' => filter_var($this->is_customizable, FILTER_VALIDATE_BOOLEAN),
            'is_in_catalog' => filter_var($this->is_in_catalog, FILTER_VALIDATE_BOOLEAN),
        ]);

        if ($this->has('caracteristics')) {
            $processedCaracteristics = [];
            foreach ($this->caracteristics as $carac) {
                // Tenter de décoder si c'est une chaîne
                if (is_string($carac)) {
                    $decoded = json_decode($carac, true);
                    // Si le décodage a réussi et que le résultat est un tableau, l'ajouter.
                    // Sinon, ignorer 
                    if (is_array($decoded)) {
                        $processedCaracteristics[] = $decoded;
                    }
                }
                // Si c'est déjà un tableau l'ajouter directement.
                else if (is_array($carac)) {
                    $processedCaracteristics[] = $carac;
                }
            }
            $this->merge(['caracteristics' => $processedCaracteristics]);
        }
    }

    /**
     * rules
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:250|unique:products',

            'category_id' => 'required',

            'description' => 'nullable|string|min:2',

            'price' => 'nullable|numeric',

            'group_tax' => 'required',

            'partner_price' => 'nullable|numeric',

            'caracteristics' => 'nullable|array',
            'caracteristics.*.label' => 'required|string|max:200',
            'caracteristics.*.type_label' => 'required|string|max:50',
            'caracteristics.*.value' => 'nullable',

            'tags' => 'nullable|array',

            'meta_title' => 'nullable',

            'meta_description' => 'nullable',

            'is_highlighted_product' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_customizable' => 'nullable|boolean',
            'is_in_catalog' => 'nullable|boolean',

            'config_code' => 'nullable|max:20',

            'location' => 'nullable',

            'image' => 'nullable|image|max:10240', // 10 Mo max

            'additional_images' => 'nullable|array',
            'additional_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240'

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
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix standard doit commencer par au moins par 1.',

            'group_tax.required' => 'Le groupe de taxation est obligatoire.',

            'partner_price.required' => 'Le prix de gros est obligatoire.',
            'partner_price.numeric' => 'Le prix de gros doit être un nombre.',
            'partner_price.min' => 'Le prix de gros doit commencer par au moins par 1.',

            'config_code.max' => 'Le code de configuration doit contenir au plus 20 caractères.',
            'config_code.required' => 'Le code de configuration est obligatoire',

            'caracteristics.*.label.required' => 'Le libellé de la caractéristique est obligatoire.',
            'caracteristics.*.type_label.required' => 'Le type du libellé de la caractéristique est obligatoire.',

            'image.required' => 'L\'image principale est obligatoire',
            'image.image' => 'Le fichier doit être une image valide (jpeg, png, bmp, gif, svg, webp).',
            'image.max' => 'L\'image ne doit pas dépasser :max kilo-octets (Ko).',

            'additional_images.array' => 'Les images doivent être envoyées sous forme de tableau.',
            'additional_images.*.image' => 'Le fichier doit être une image.',
            'additional_images.*.mimes' => 'Le fichier doit être de type :values.',
            'additional_images.*.max' => 'La taille de l\'image ne doit pas dépasser 10 Mo.',

        ];
    }
}
