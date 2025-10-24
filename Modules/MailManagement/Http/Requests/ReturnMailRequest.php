<?php

namespace Modules\MailManagement\Http\Requests;

use Modules\HRManagement\Entities\Group;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class ReturnMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prépare les données pour la validation (convertit les UUIDs en IDs).
     */
    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            $employees = Employee::whereIn('uuid', $this->employees)->pluck('id')->toArray();
            $this->merge(['employee_ids' => $employees ?? []]);
        }   
        if ($this->has('departments') && is_array($this->departments)) {
            $departments = Department::whereIn('uuid', $this->departments)->pluck('id')->toArray();
            $this->merge(['department_ids' => $departments ?? []]);
        }
        if ($this->has('groups') && is_array($this->groups)) {
            $groups = Group::whereIn('uuid', $this->groups)->pluck('id')->toArray();
            $this->merge(['group_ids' => $groups ?? []]);
        }
    }


    public function rules(): array
    {
        return [
            'decision' => 'nullable|string',
            'return_to_president' => 'nullable|boolean',
            
            'employee_ids' => 'nullable|array', // Maintenant c'est 'employees' (UUIDs)
            'employee_ids.*' => 'exists:employees,id', // Valider les UUIDs
            
            'department_ids' => 'nullable|array', // Maintenant c'est 'departments' (UUIDs)
            'department_ids.*' => 'exists:departments,id', // Valider les UUIDs
            
            'group_ids' => 'nullable|array', // Maintenant c'est 'groups' (UUIDs)
            'group_ids.*' => 'exists:groups,id', // Valider les UUIDs
            
            // Validation personnalisée pour s'assurer qu'une destination est spécifiée
            // sauf si 'return_to_president' est vrai.
            // Si return_to_president est faux, au moins un des tableaux (employees, departments, groups)
            // doit contenir des éléments.
            'destination_required' => [
                'sometimes', // Appliquer cette règle uniquement si 'return_to_president' est faux
                function ($attribute, $value, $fail) {
                    if (!$this->input('return_to_president') && 
                        empty($this->input('employees')) && 
                        empty($this->input('departments')) && 
                        empty($this->input('groups'))
                    ) {
                        $fail('Vous devez spécifier une destination (employé, département, groupe) ou choisir de retourner au président.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.string' => 'Le champ décision doit être une chaîne de caractères.',
            'return_to_president.boolean' => 'Le champ "return_to_president" doit être un booléen.',
            'employee_ids.*' => 'Le champ "employee_ids" doit être un tableau.',
            'department_ids.*' => 'Le champ "department_ids" doit être un tableau.',
            'group_ids.*' => 'Le champ "group_ids" doit être un tableau.',
        ];
    }
}