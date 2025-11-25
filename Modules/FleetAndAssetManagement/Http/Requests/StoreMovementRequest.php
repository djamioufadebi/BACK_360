<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Enums\PurposeType;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class StoreMovementRequest extends FormRequest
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

        if ($this->filled('driver_uuid')) {
            $driver = Employee::where('uuid', $this->input('driver_uuid'))->first();
            $this->merge(['driver_id' => $driver?->id]);
        }

        if ($this->filled('from_site_uuid')) {
            $from_site = Site::where('uuid', $this->input('from_site_uuid'))->first();
            $this->merge(['from_site_id' => $from_site?->id]);
        }

        if ($this->filled('to_site_uuid')) {
            $to_site = Site::where('uuid', $this->input('to_site_uuid'))->first();
            $this->merge(['to_site_id' => $to_site?->id]);
        }
    }


    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'from_site_id' => 'nullable|exists:sites,id',
            'to_site_id' => 'nullable|exists:sites,id',
            'driver_id' => 'nullable|exists:employees,id',
            'started_at' => 'nullable',
            'ended_at' => 'nullable',
            'purpose' => ['required', Rule::in(['transfer', 'maintenance', 'rental', 'repair', 'test', 'other'])],
            'odometer_start' => 'nullable',
            'odometer_end' => 'nullable',
            'horameter_start' => 'nullable',
            'horameter_end' => 'nullable',
            'fuel_used' => 'nullable',
            'notes' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L’équipement est obligatoire.',
            'from_site_id.exists' => 'Le site de départ choisi n’existe pas.',
            'to_site_id.exists' => 'Le site d’arrivée choisi n’existe pas.',
            'driver_id.exists' => 'L’employé choisi n’existe pas.',
            'purpose.required' => 'Le but est obligatoire.',
            'purpose.in' => 'Le but est soit transfer, maintenance, rental, repair, test ou other.',
        ];
    }
}