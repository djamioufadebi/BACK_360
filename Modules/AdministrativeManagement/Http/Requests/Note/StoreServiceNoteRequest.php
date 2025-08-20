<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreServiceNoteRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'audience_type' => ['nullable', 'string', 'in:public,private,specific'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:published_at'],
            'employee_uuids' => ['nullable', 'array', 'required_if:audience_type,private'],
            'employee_uuids.*' => ['exists:employees,uuid'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'Le champ titre est requis.',
            'content.required' => 'Le champ contenu est requis.',
            'audience_type.in' => 'Le type d\'audience doit être "public", "privé" ou "specific".',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'published_at.date' => 'La date de publication doit être une date valide.',
            'published_at.required_if' => 'La date de publication est requise pour un audience_type "private".',
            'employee_uuids.required_if' => 'Les identifiants des employés sont requis pour un audience_type "private".',
            'employee_uuids.*.exists' => 'L\'identifiant de l\'employé spécifié n\'existe pas.',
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
