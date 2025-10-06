<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class ForwardMailAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    protected function prepareForValidation()
    {
        // l'employée est recherchée par son uuid
        if ($this->has('employees') && is_array($this->employees)) {

            $employees = Employee::whereIn('uuid', $this->employees)->pluck('id')->toArray();
            
            // On fusionne le tableau d'IDs dans la requête pour la validation
            $this->merge(['employees' => $employees]);
        }

        if ($this->has('departments') && is_array($this->departments)) {
            $departmentIds = Department::whereIn('uuid', $this->departments)->pluck('id')->toArray();
            $this->merge(['departments' => $departmentIds]);
        }
    }

    public function rules(): array
    {
        return [
            'employees' => 'nullable',
            'employees.*' => 'exists:employees,id',
            'departments' => 'nullable',
            'departments.*' => 'exists:departments,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'deadline' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'action' => 'nullable|string',
            'remarks' => 'nullable|string',
            'parent_id' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Le champ destinataire est obligatoire.',
            'employees.array' => 'Le champ destinataire doit être un tableau.',
            'employees.*.exists' => 'Le destinataire spécifié n\'existe pas.',
            'deadline.after_or_equal' => 'La date limite doit être supérieure ou égale à aujourd\'hui.',

        ];
    }
}