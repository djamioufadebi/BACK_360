<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class ImportProductsJsonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $products = $this->input('products', []);

        $normalized = [];

        foreach ($products as $rawProduct) {
            $normalized[] = [
                'reference' => $rawProduct['reference'] ?? $rawProduct['Référence'] ?? null,
                'name' => $rawProduct['name'] ?? $rawProduct['Nom'] ?? null,
                'price' => $rawProduct['price'] ?? $rawProduct['Prix HT'] ?? $rawProduct['Prix'] ?? null,
                'partner_price' => $rawProduct['partner_price'] ?? $rawProduct['Prix partenaire'] ?? null,
                'description' => $rawProduct['description'] ?? $rawProduct['Description'] ?? null,
                'group_tax' => $rawProduct['group_tax'] ?? null,
                'config_code' => $rawProduct['config_code'] ?? null,
                'location' => $rawProduct['location'] ?? null,
                'is_in_catalog' => $this->parseBoolean($rawProduct['is_in_catalog'] ?? $rawProduct['En catalogue'] ?? null),
                'is_active' => $this->parseBoolean($rawProduct['is_active'] ?? $rawProduct['Actif'] ?? null),
                'is_customizable' => $this->parseBoolean($rawProduct['is_customizable'] ?? $rawProduct['Personnalisable'] ?? null),
                'is_highlighted_product' => $this->parseBoolean($rawProduct['is_highlighted_product'] ?? $rawProduct['Produit mis en avant'] ?? null),
                'characteristics' => $rawProduct['characteristics'] ?? $rawProduct['caracteristics'] ?? [],
                'tags' => $rawProduct['tags'] ?? [],
                // ON GARDE UNE COPIE BRUTE POUR LE DEBUG
                '_raw' => $rawProduct,
            ];
        }

        // ON REMPLACE LE TABLEAU ORIGINAL PAR UN AVEC CLÉS NUMÉRIQUES
        $this->merge(['products' => $normalized]);
    }

    public function rules(): array
    {
        return [
            'products' => 'required|array|min:1|max:1000',
            'products.*.reference' => 'required|string|max:50|unique:products,reference',
            'products.*.name' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.partner_price' => 'nullable|numeric|min:0',
            'products.*.description' => 'nullable|string',
            'products.*.group_tax' => 'nullable|string|max:50',
            'products.*.config_code' => 'nullable|string|max:30',
            'products.*.location' => 'nullable|string|max:100',

            'products.*.is_in_catalog' => 'boolean',
            'products.*.is_active' => 'boolean',
            'products.*.is_customizable' => 'boolean',
            'products.*.is_highlighted_product' => 'boolean',

            'products.*.characteristics' => 'nullable|array',
            'products.*.characteristics.*.label' => 'required_with:products.*.characteristics|string|max:100',
            'products.*.characteristics.*.type_label' => 'required_with:products.*.characteristics|string|in:text,number,select,boolean,date',
            'products.*.characteristics.*.value' => 'required_with:products.*.characteristics',

            'products.*.tags' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'Le tableau des produits est obligatoire.',
            'products.max' => 'Vous ne pouvez pas importer plus de 1000 produits à la fois.',

            'products.*.reference.required' => 'La référence est obligatoire (ligne :index).',
            'products.*.reference.unique' => 'La référence ":input" existe déjà (ligne :index).',
            'products.*.reference.max' => 'La référence ne doit pas dépasser 50 caractères (ligne :index).',

            'products.*.name.required' => 'Le nom du produit est obligatoire (ligne :index).',

            'products.*.price.required' => 'Le prix est obligatoire (ligne :index).',
            'products.*.price.numeric' => 'Le prix doit être un nombre (ligne :index).',

            'products.*.characteristics.*.label.required_with' => 'Le libellé de la caractéristique est obligatoire (ligne :index).',
            'products.*.characteristics.*.value.required_with' => 'La valeur de la caractéristique est obligatoire (ligne :index).',

            'products.*.tags.*.exists' => 'Le tag avec l\'UUID :input n\'existe pas (ligne :index).',
        ];
    }

    protected function parseBoolean($value): bool
    {
        return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'oui', 'o'], true);
    }

    // Pour avoir des messages d'erreur avec numéro de ligne
    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->messages();

        $formatted = [];
        foreach ($errors as $key => $messages) {
            preg_match('/products\.(\d+)\./', $key, $matches);
            $line = $matches[1] ?? '?';
            $line = (int) $line + 2; // +2 car Excel commence à ligne 2

            foreach ($messages as $msg) {
                $formatted[] = "Ligne $line : ".str_replace(':index', $line, $msg);
            }
        }

        throw ValidationException::withMessages([
            'products' => $formatted,
        ]);
    }
}
