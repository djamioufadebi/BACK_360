<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddParticipantsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'employee_uuids' => ['required', 'array', 'min:1'],
            'employee_uuids.*' => ['exists:employees,uuid'],
        ];
    }

    public function messages()
    {
        return [
            'employee_uuids.required' => 'Au moins un employé doit être sélectionné.',
            'employee_uuids.*.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }
}
