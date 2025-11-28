<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class MaintenanceBeforeSaveRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $equipment_uuid = $this->has('equipment_uuid');

        if ($equipment_uuid) {
            $equipment = Equipment::where('uuid', $this->equipment_uuid)->first();
            $this->merge([
                'equipment_id' => $equipment->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'type' => 'required|in:kilometric,hourly,calendar',
            'every_value' => 'required',
            'every_unit' => 'nullable',
            'last_done_km' => 'nullable',
            'last_done_hours' => 'nullable',
            'last_done_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L\'UUID de l\'équipement est requis.',
            'equipment_id.exists' => 'L\'équipement n\'existe pas.',
            'type.required' => 'Le type de maintenance est requis.',
            'type.in' => 'Le type de maintenance doit être kilometric, hourly ou calendar.',
            'every_value.required' => 'La valeur de fréquence est requise.',
            'every_unit.nullable' => 'L\'unité de fréquence est optionnelle.',
            'last_done_km.nullable' => 'Le dernier kilométrage effectué est optionnel.',
            'last_done_hours.nullable' => 'Le dernier nombre d\'heures d\'utilisation effectué est optionnel.',
            'last_done_date.nullable' => 'La dernière date de maintenance est optionnelle.',
        ];
    }
}
