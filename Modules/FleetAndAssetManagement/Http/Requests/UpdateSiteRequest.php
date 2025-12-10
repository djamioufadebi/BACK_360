<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class UpdateSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $hasManager = $this->has('manager_uuid');

        if ($hasManager) {
            $employee = Employee::where('uuid', $this->manager_uuid)->first();
            $this->merge([
                'manager_id' => $employee->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
         $site = $this->route('site');
        $ignore_id = $site ? $site->id : null;
        return [
            'code' => 'nullable',
            'name' => 'required|max:255|unique:sites,name,' . $ignore_id,
            'type' => 'nullable|in:site,warehouse,workshop',
            'address' => 'nullable|max:255',
            'city' => 'nullable|max:255',
            'state' => 'nullable|max:255',
            'zip_code' => 'nullable|max:255',
            'country' => 'nullable|max:255',
            'latitude' => 'nullable|max:255',
            'longitude' => 'nullable|max:255',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'manager_id' => 'nullable|exists:employees,id',
            'responsible_name' => 'nullable|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom est deja utilisé.',
            'type.in' => 'Le type doit etre site, entrepôt ou atelier',
        ];
    }
}