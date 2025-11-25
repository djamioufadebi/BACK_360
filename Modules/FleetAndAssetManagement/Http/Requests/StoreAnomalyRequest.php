<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Modules\FleetAndAssetManagement\Enums\AnomalySeverityType;

class StoreAnomalyRequest extends FormRequest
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
            $this->merge(['employee_id' => $employee?->id]);
        }

        if ($this->filled('site_uuid')) {
            $site = Site::where('uuid', $this->input('site_uuid'))->first();
            $this->merge(['site_id' => $site?->id]);
        }

        if ($this->filled('logbook_entry_uuid')) {
            $logbook_entry = LogbookEntry::where('uuid', $this->input('logbook_entry_uuid'))->first();
            $this->merge(['logbook_entry_id' => $logbook_entry?->id]);
        }
    }


    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'logbook_entry_id' => 'nullable|exists:logbook_entries,id',
            'anomaly_date' => 'nullable',
            'title' => 'required',
            'description' => 'nullable',
            'severity' => ['required',  Rule::in(AnomalySeverityType::toArray())],
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L’équipement est obligatoire.',
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre doit contenir au maximum 191 caractères.',
            'severity.required' => 'Le niveau de sévérité est obligatoire.',
            'severity.in' => 'Le niveau de sévérité doit être parmi : '.implode(',', AnomalySeverityType::toArray()).'.',
        ];
    }
}