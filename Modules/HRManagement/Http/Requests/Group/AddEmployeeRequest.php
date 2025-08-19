<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => 'required|array',
            'employee_uuids.*' => 'exists:employees,uuid',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.required' => 'Les identifiants des employés sont requis.',
            'employee_uuids.array' => 'Les identifiants des employés doivent être un tableau.',
            'employee_uuids.*.exists' => 'Un des identifiants des employés n\'existe pas.',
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
