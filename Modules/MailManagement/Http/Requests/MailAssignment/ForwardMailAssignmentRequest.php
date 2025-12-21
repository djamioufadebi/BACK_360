<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailAssignment;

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

        $parent_uuid_from_request = $this->input('parent_assignment_uuid');

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_uuid_from_request !== null && is_string($parent_uuid_from_request)) {

            // Cherche le département par son UUID
            $parent_assignment = MailAssignment::where('uuid', $parent_uuid_from_request)->first();
            
            if ($parent_assignment) {
                // Si le département est trouvée
                $this->merge([
                    'parent_id' => $parent_assignment->id,
                ]);
            }
        }

    }

    public function rules(): array
    {
        return [
            'employees' => 'nullable',
            'employees.*' => 'exists:employees,id',
            'departments' => 'nullable',
            'departments.*' => 'exists:departments,id',
            'parent_id' => 'nullable|exists:mail_assignments,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'delay_hours' => 'nullable',
            'deadline' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'action' => 'nullable|string',
            'remarks' => 'nullable|string',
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