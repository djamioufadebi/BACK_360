<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class StoreSiteRequest extends FormRequest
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
        return [
            'code' => 'nullable',
            'name' => 'required|unique:sites,name|max:255',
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
            'responsible_name' => 'nullable|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.unique' => 'Ce nom est deja utilisé.',
            'type.in' => 'Le type doit être site, entrepôt ou atelier',
        ];
    }

}