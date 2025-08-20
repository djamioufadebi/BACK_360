<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RemoveEmployeesFromGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => 'required|array',
            'employee_uuids.*' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.required' => 'L\'identifiant des employés est requis.',
            'employee_uuids.array' => 'L\'identifiant des employés doit être un tableau.',
            'employee_uuids.*.required' => 'L\'identifiant des employés est requis.',
            'employee_uuids.*.string' => 'L\'identifiant des employés doit être une chaîne de caractères.',
        ];
    }

    public function attributes(): array
    {
        return [
            'employee_uuids' => 'identifiant des employés',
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
