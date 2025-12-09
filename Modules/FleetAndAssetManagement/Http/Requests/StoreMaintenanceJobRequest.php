<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;

class StoreMaintenanceJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $equipmentUuid = $this->has('equipment_uuid');

        if ($equipmentUuid) {
            $equipment = Equipment::where('uuid', $this->equipment_uuid)->first();
            $this->merge([
                'equipment_id' => $equipment->id ?? null,
            ]);
        }

        //maintenance_plan_id
        $maintenancePlanUuid = $this->has('maintenance_plan_uuid');
       
        if($maintenancePlanUuid) {
            $maintenancePlan = MaintenancePlan::where('uuid', $this->maintenance_plan_uuid)->first();
            $this->merge([
                'maintenance_plan_id' => $maintenancePlan->id ?? null,
            ]);
        }

        $hasSupplier = $this->has('technician_uuid');
        if ($hasSupplier) {
            $supplier = Contact::where('uuid', $this->technician_uuid)->first();
            $this->merge([
                'technician_id' => $supplier->id ?? null,
            ]);
        }
    }


    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_plan_id' => 'nullable|exists:maintenance_plans,id',
            'title' => 'required',
            'type' => ['required', Rule::in(['preventive', 'corrective'])],
            'started_at' => 'nullable',
            'ended_at' => 'nullable',
            'workshop' => ['nullable', Rule::in(['internal', 'external'])],
            'technician_id' => 'nullable|exists:contacts,id',
            'cost' => 'nullable',
            'downtime_hours' => 'nullable',
            'description' => 'nullable'
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L\'équipement est obligatoire',
            'equipment_id.exists' => 'L\'équipement n\'existe pas',
            'maintenance_plan_id.exists' => 'Le plan de maintenance n\'existe pas',
            'title.required' => 'Le titre de la maintenance est obligatoire',
            'type.required' => 'Le type de maintenance est obligatoire',
            'type.in' => 'Le type doit être soit "preventive" soit "corrective"',
            'technician_id.required' => 'Le technicien est obligatoire',
            'technician_id.exists' => 'Le technicien n\'existe pas'
        ];
    }
}
