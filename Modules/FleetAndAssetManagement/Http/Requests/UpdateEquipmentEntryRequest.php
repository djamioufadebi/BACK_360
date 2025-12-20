<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ProductManagement\Entities\Store;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class UpdateEquipmentEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $input = [];

         // 2. Conversion store_uuid → store_id
        if ($this->filled('store_uuid')) {
            $store_id = Store::where('uuid', $this->store_uuid)->value('id');
            $input['store_id'] = $store_id ?: null;
        }


        // 4. Conversion des items : equipment_uuid → equipment_id
        if ($this->has('lines') && is_array($this->lines)) {
            $normalizedItems = [];

            foreach ($this->lines as $item) {
                $equipment_id = null;

                if (! empty($item['equipment_uuid'])) {
                    $equipment_id = Equipment::where('uuid', $item['equipment_uuid'])->value('id');
                } elseif (! empty($item['equipment_id'])) {
                    $equipment_id = $item['equipment_id'];
                }

                $normalizedItems[] = [
                    'equipment_id' => $equipment_id,
                    'quantity' => $item['quantity'] ?? null,
                    'batch_number' => $item['batch_number'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                    'comment' => $item['comment'] ?? null,
                ];
            }

            $input['lines'] = $normalizedItems;
        }

        // ON MERGE TOUT EN UNE FOIS → PROPRE ET SÛR
        $this->merge($input);
    }

    public function rules(): array
    {
        return [
            'store_id' => 'required|exists:stores,id',
            'entry_date' => 'required|date',
            'comment' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.equipment_id' => 'required|exists:equipments,id',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.batch_number' => 'nullable|string',
            'lines.*.expiry_date' => 'nullable|date',
            'lines.*.comment' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'store_id.required' => 'Le magasin est obligatoire.',
            'store_id.exists' => 'Le magasin n\'existe pas.',
            'entry_date.required' => 'La date de l\'entrée est obligatoire.',
            'entry_date.date' => 'La date de l\'entrée doit être une date valide.',
            'comment.string' => 'Le commentaire doit être une chaîne de caractères.',
            'lines.required' => 'Les lignes sont obligatoires.',
            'lines.array' => 'Les lignes doivent être un tableau.',
            'lines.min' => 'Vous devez spécifier au moins une ligne.',
            'lines.*.equipment_id.required' => 'Le matériel est obligatoire.',
            'lines.*.equipment_id.exists' => 'Le matériel n\'existe pas.',
            'lines.*.quantity.required' => 'La quantité est obligatoire.',
            'lines.*.quantity.integer' => 'La quantité doit être un entier.',
            'lines.*.quantity.min' => 'La quantité doit être supérieure ou égale à 1.',
            'lines.*.batch_number.string' => 'Le numéro de série doit être une chaîne de caractères.',
            'lines.*.expiry_date.date' => 'La date d\'expiration doit être une date valide.',
            'lines.*.comment.string' => 'Le commentaire doit être une chaîne de caractères.',
        ];
    }
}