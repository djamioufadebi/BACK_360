<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Foundation\Http\FormRequest;

class StoreLogbookEntryRequest extends FormRequest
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

        if ($this->filled('employee_uuid')) {
            $employee = Employee::where('uuid', $this->input('employee_uuid'))->first();
            $this->merge(['driver_id' => $employee?->id]);
        }

        if ($this->filled('site_uuid')) {
            $site = Site::where('uuid', $this->input('site_uuid'))->first();
            $this->merge(['site_id' => $site?->id]);
        }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'driver_id' => 'nullable|exists:employees,id',
            'log_date' => 'required|date',
            'site_id' => 'nullable|exists:sites,id',
            'destination' => 'nullable|string',
            'work_performed' => 'nullable|string',
            'odometer_start' => 'nullable|integer',
            'odometer_end' => 'nullable|integer',
            'horameter_start' => 'nullable|numeric',
            'horameter_end' => 'nullable|numeric',
            'fuel_added_liters' => 'nullable|numeric',
            'fuel_price_per_liter' => 'nullable|numeric',
            'observations' => 'nullable|string',
            'anomaly_reported' => 'nullable|boolean',
            'signature' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L’équipement est obligatoire.',
            'driver_id.exists' => 'L’employé choisi n’existe pas.',
            'site_id.exists' => 'Le site choisi n’existe pas.',
        ];
    }
}