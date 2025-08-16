<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateServiceNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'audience_type' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:published_at'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['exists:employees,id'],
            'employee_ids_to_remove' => ['sometimes', 'array'],
            'employee_ids_to_remove.*' => ['exists:employees,id'],
        ];
    }

    public function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',

            'audience_type.in' => 'Le type d\'audience doit être "all", "department" ou "specific".',

            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',

            'created_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',

            'employee_ids.required_if' => 'Les identifiants des employés sont requis pour un audience_type "specific".',

            'employee_ids.*.exists' => 'L\'identifiant de l\'employé spécifié n\'existe pas.',

            'employee_ids_to_remove.*.exists' => 'L\'identifiant de l\'employé à retirer n\'existe pas.',
        ];
    }
}
