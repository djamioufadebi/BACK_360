<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class StoreEquipmentAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->filled('equipment_uuid')) {
            $equipment = Equipment::where('uuid', $this->input('equipment_uuid'))->first();
            $this->merge(['equipment_id' => $equipment?->id]);
        }

        if ($this->filled('employees')) {
            $equipment = Employee::where('uuid', $this->input('employees'))->first();
            $this->merge(['employee_id' => $equipment?->id]);
        }

        if ($this->filled('site_uuid')) {
            $equipment = Site::where('uuid', $this->input('site_uuid'))->first();
            $this->merge(['site_id' => $equipment?->id]);
        }

        // if ($this->filled('warehouse_uuid')) {
        //     $equipment = Warehouse::where('uuid', $this->input('warehouse_uuid'))->first();
        //     $this->merge(['warehouse_id' => $equipment?->id]);
        // }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required','exists:equipments,id'],
            'employee_id' => ['nullable','exists:employees,id'],
            'site_id' => ['nullable','exists:sites,id'],
            // 'warehouse_id' => ['nullable','exists:warehouses,id'],
            'assigned_at' => ['nullable'],
            'horameter_start' => ['nullable'],
            'odometer_start' => ['nullable'],
            'notes' => ['nullable']
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L’identifiant de l’équipement est obligatoire.',
            'employee_id.exists' => 'L’identifiant de l’employée est obligatoire.',
            'site_id.exists' => 'L’identifiant du site est obligatoire.',
        ];
    }
}