<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class PublishNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'employees' => $employees,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'employees' => ['nullable', 'array'],
            'employees.*' => ['exists:employees,id'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'employees.*.exists' => 'L\'employé spécifié n\'existe pas.',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à aujourd\'hui.',
            'expiration_date.date' => 'La date d\'expiration doit être une date valide.',
        ];
    }
    
}
