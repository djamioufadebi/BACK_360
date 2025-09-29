<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\ClientManagement\Entities\Client;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StoreAdminProformaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $client_id = Contact::where('uuid', $this->input('client_uuid'))->value('id');
        if(!$client_id){
            throw new ModelNotFoundException("Client non trouvé");
        }
        
        $products = $this->input('products');

        $transformed_products = [];
        // Récupérer tous les uuids pour éviter plusieurs requêtes
        $product_uuids_to_find = [];
        // Collecter tous les UUIDs de produits uniques
        if (is_array($products)) {
            foreach ($products as $product_item) {
                $product_uuid = $product_item['product_uuid'] ?? null;
                if ($product_uuid) {
                    $product_uuids_to_find[] = $product_uuid;
                }
            }
        }

        // Charger tous les produits nécessaires en une seule requête
        $products_by_uuid = [];
        if (!empty($product_uuids_to_find)) {
            $products_by_uuid = Product::whereIn('uuid', array_unique($product_uuids_to_find))
                ->get()
                // organise les résultats de la collection en utilisant l'UUID comme clé
                ->keyBy('uuid');
        }

        // Transformer les produits en utilisant les produits chargés
        if (is_array($products)) {
            foreach ($products as $product_item) {
                $product_uuid = $product_item['product_uuid'] ?? null;

                if ($product_uuid && isset($products_by_uuid[$product_uuid])) {
                    $product_model = $products_by_uuid[$product_uuid];
                    $product_item['product_id'] = $product_model->id;
                }
                $transformed_products[] = $product_item;
            }
        }

        $this->merge(['products' => $transformed_products, 'client_id' => $client_id]);
    }

    public function rules(): array
    {
        return [
            //'date_proforma' => 'required',
            'client_id' => 'required|integer|exists:contacts,id',
            'notes' => 'nullable',
            'subject' => 'nullable',
            'condition_payment' => 'nullable',
            'discount' => 'nullable|numeric|min:0',
            'taxe' => 'nullable|numeric|min:0',
            'taib' => 'nullable|numeric|min:0',
            'delivery_cost' => 'nullable|numeric|min:0',
            'country' => 'required|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0',
            'products.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            //'date_proforma.required' => 'La date est obligatoire.',
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.integer' => 'Le client doit être un identifiant valide.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',

            'country.required' => 'Le pays est obligatoire.',
            'country.string' => 'Le code pays est une chaine de caractères.',

            'products.*.product_id.required' => 'Le produit est obligatoire.',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantity.numeric' => 'La quantité doit être un nombre.',
            'products.*.quantity.min' => 'La quantité doit être au moins de 0.',
            'products.*.unit_price.required' => 'Le prix unitaire du produit est obligatoire.',
            'products.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'products.*.unit_price.min' => 'Le prix unitaire doit être au moins de 0.',

        ];
    }
}
