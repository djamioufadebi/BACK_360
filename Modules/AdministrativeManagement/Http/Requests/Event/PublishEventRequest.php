<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PublishEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'uuid' => 'required|exists:events,uuid',
            'employee_uuids' => 'required|array',
            'employee_uuids.*' => 'required|string|exists:employees,uuid',
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'L\'UUID de l\'événement est requis.',
            'uuid.exists' => 'L\'événement n\'existe pas.',
            'employee_uuids.required' => 'La liste des UUID des employés est requise.',
            'employee_uuids.array' => 'Les UUID doivent être fournis sous forme de tableau.',
            'employee_uuids.*.string' => 'Chaque UUID doit être une chaîne de caractères.',
            'employee_uuids.*.exists' => 'Un ou plusieurs UUID d\'employés n\'existent pas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'uuid' => 'UUID de l\'événement',
            'employee_uuids' => 'Liste des UUID des employés',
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
