<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->filled('equipment_type_uuid')) {
            $type = EquipmentType::where('uuid', $this->input('equipment_type_uuid'))->first();
            $this->merge(['equipment_type_id' => $type?->id]);
        }

        if ($this->filled('current_site_uuid')) {
            $site = Site::where('uuid', $this->input('current_site_uuid'))->first();
            $this->merge(['current_site_id' => $site?->id]);
        }

        if ($this->filled('current_holder_uuid')) {
            $holder = Employee::where('uuid', $this->input('current_holder_uuid'))->first();
            $this->merge(['current_holder_id' => $holder?->id]);
        }

        if ($this->filled('driver_uuid')) {
            $driver = Employee::where('uuid', $this->input('driver_uuid'))->first();
            $this->merge(['driver_id' => $driver?->id]);
        }

        if ($this->filled('department_uuid')) {
            $department = Department::where('uuid', $this->input('department_uuid'))->first();
            $this->merge(['department_id' => $department?->id]);
        }
    }
    public function rules(): array
    {
         $equipment = $this->route('equipment');
        $ignore_id = $equipment ? $equipment->id : null;

           
        return [
            'equipment_type_id' => 'required|exists:equipment_types,id',
            'current_site_id' => 'nullable|exists:sites,id',
            'current_holder_id' => 'nullable|exists:employees,id',
            'driver_id' => 'nullable|exists:employees,id',
            'department_id' => 'nullable|exists:departments,id',
            'name' => 'required|unique:equipments,name,' . $ignore_id . '|max:255',
            'brand' => 'nullable',
            'model' => 'nullable',
            'serial_number' => 'nullable|unique:equipments,serial_number,' . $ignore_id,
            'status' => 'nullable',
            'characteristic' => 'nullable',
            'metadata' => 'nullable',
            'is_active' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_type_id.required' => 'Le type d’équipement est obligatoire.',
            'department_id.required' => 'Le service est obligatoire.',
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Un équipement avec ce nom existe déjà .',
            'serial_number.unique' => 'Un équipement avec ce numéro de série existe déjà .',
        ];
    }

}