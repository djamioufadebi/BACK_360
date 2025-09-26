<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\SupplyDetail;

class StoreWarehousingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $store_uuid = $this->input('store_id');
        $supply_details = $this->input('supply_details');

        $store_id = null;
        if ($store_uuid) {
            $store = Store::where('uuid', $store_uuid)->first();
            if (!$store) {
                throw new ModelNotFoundException('Magasin non trouvé');
            }
            $store_id = $store->id;
        }

        $transformed_supply_details = [];
        // Récupérer tous les uuids pour éviter plusieurs requêtes
        $supply_details_uuids_to_find = [];
        // Collecter tous les UUIDs des détails de l'appro
        if (is_array($supply_details)) {
            foreach ($supply_details as $supply_details_item) {
                $supply_detail_uuid = $supply_details_item['supply_detail_uuid'] ?? null;
                if ($supply_detail_uuid) {
                    $supply_details_uuids_to_find[] = $supply_detail_uuid;
                }
            }
        }

        // Charger toutes les lignes nécessaires en une seule requête
        $supply_detail_by_uuid = [];
        if (!empty($supply_details_uuids_to_find)) {
            $supply_detail_by_uuid = SupplyDetail::whereIn('uuid', array_unique($supply_details_uuids_to_find))
                ->get()
                // organise les résultats de la collection en utilisant l'UUID comme clé
                ->keyBy('uuid');
        }

        if (is_array($supply_details)) {
            foreach ($supply_details as $supply_details_item) {
                $supply_detail_uuid = $supply_details_item['supply_detail_uuid'] ?? null;

                if ($supply_detail_uuid && isset($supply_detail_by_uuid[$supply_detail_uuid])) {
                    $supply_detail_model = $supply_detail_by_uuid[$supply_detail_uuid];
                    $supply_details_item['supply_detail_id'] = $supply_detail_model->id;
                }
                $transformed_supply_details[] = $supply_details_item;
            }
        }
        $this->merge([
            'supply_details' => $transformed_supply_details,
            'store_id' => $store_id,
        ]);

    }

    public function rules(): array
    {
        return [
            'store_id' => 'required|exists:stores,id',
            'supply_details' => 'required|array|min:1',
            'supply_details.*.supply_detail_id' => 'required|exists:supply_details,id',
            'supply_details.*.quantity_stored' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'store_id.required' => 'Le magasin est obligatoire',
            'supply_details.*.supply_detail_id.exists' => 'Le détail approvisionnement sélectionné n\'existe pas.',
            'supply_details.*.supply_detail_id.required' => 'La ligne d\'approvisionnement est obligatoire',
            'supply_details.*.quantity_stored.numeric' => 'La quantité doit être un nombre.',
            'supply_details.*.quantity_stored.min' => 'La quantité doit être au moins de 0.',
        ];
    }
}
