<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class ForwardTreatmentRequest extends FormRequest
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
    }

    public function rules(): array
    {
        return [
            'employees' => 'required',
            'employees.*' => 'exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Le champ destinataire est obligatoire.',
            'employees.array' => 'Le champ destinataire doit être un tableau.',
            'employees.*.exists' => 'Le destinataire spécifié n\'existe pas.',
        ];
    }
}