<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;

class StoreMaintenancePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $equipment_uuid = $this->has('equipment_uuid');
        $equipment_type_uuid = $this->has('equipment_type_uuid');

        if ($equipment_uuid) {
            $equipment = Equipment::where('uuid', $this->equipment_uuid)->first();
            $this->merge([
                'equipment_id' => $equipment->id ?? null,
            ]);
        }

        if ($equipment_type_uuid) {
            $equipment_type = EquipmentType::where('uuid', $this->equipment_type_uuid)->first();
            $this->merge([
                'equipment_type_id' => $equipment_type->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => 'nullable|exists:equipments,id',
            'equipment_type_id' => 'nullable|exists:equipment_types,id',
            'name' => 'required|string|max:191',
            'type' => ['required', Rule::in(['kilometric','hourly','calendar'])],
            'every_value' => 'required|numeric',
            'every_unit' => ['required', Rule::in(['km', 'hours', 'months', 'years'])],
            'next_due_km' => 'nullable',
            'next_due_hours' => 'nullable',
            'next_due_date' => 'nullable',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L\'équipement est obligatoire',
            'equipment_id.exists' => 'L\'équipement n\'existe pas',
            'equipment_type_id.required' => 'Le type d\'équipement est obligatoire',
            'equipment_type_id.exists' => 'Le type d\'équipement n\'existe pas',
            'name.required' => 'Le nom est obligatoire',
            'name.string' => 'Le nom doit être une chaîne de caractères',
            'name.max' => 'Le nom doit contenir au maximum 191 caractères',
            'type.required' => 'Le type est obligatoire',
            'type.in' => 'Le type doit être soit kilometric, hourly ou calendar',
            'every_value.required' => 'La périodicité de la maintenance est obligatoire',
            'every_value.numeric' => 'La périodicité de la maintenance doit être un nombre',
            'every_unit.required' => 'L\'unité est obligatoire',
            'every_unit.in' => 'L\'unité doit être soit en km, hours, months ou years',
            'every_unit.string' => 'L\'unité doit être une chaîne de caractères',
            'next_due_km.required' => 'Le prochain entretien est obligatoire',
            'next_due_km.numeric' => 'Le prochain entretien doit être un nombre',
            'next_due_hours.required' => 'Le prochain entretien est obligatoire',
            'next_due_hours.numeric' => 'Le prochain entretien doit être un nombre',
            'next_due_date.required' => 'La date est obligatoire',
            'next_due_date.date' => 'La date doit être une date',
            'is_active.required' => 'L\'actif est obligatoire',
            'is_active.boolean' => 'L\'actif doit être un booléen',
        ];
    }

    public function attributes(): array
    {
        return [
            'equipment_id' => 'Équipement',
            'equipment_type_id' => 'Type d\'équipement',
            'name' => 'Nom',
            'type' => 'Type',
            'every_value' => 'Valeur',
            'every_unit' => 'Unité',
            'next_due_km' => 'Prochain entretien en km',
            'next_due_hours' => 'Prochain entretien en heure',
            'next_due_date' => 'Date',
            'is_active' => 'Actif',
            'is_active.boolean' => 'L\'actif doit être un booléen',
            'every_unit.in' => 'L\'unité doit être soit en kilomètre, heure, mois ou année',
        ];
    }
}