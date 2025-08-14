<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddParticipantsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules()
    {
        return [
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['exists:employees,id'],
        ];
    }

    public function messages()
    {
        return [
            'employee_ids.required' => 'Au moins un employé doit être sélectionné.',
            'employee_ids.*.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }
}
