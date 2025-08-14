<?php

namespace Modules\AdministrativeManagement\Http\Requests\Announce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateAnnounceRequest extends FormRequest
{
    public function authorize(): bool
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
            'priority' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'visibility_scope' => ['nullable', 'string'],
            'target_departments' => ['nullable', 'array'],
            'is_published' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'published_by' => ['nullable', 'integer', 'exists:users,id'],
            'publish_at' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_archived' => ['nullable', 'boolean'],
            'file_path' => ['nullable', 'string'],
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
    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'priority.in' => 'La priorité doit être "low", "medium" ou "high".',
            'is_active.boolean' => 'Le champ "is_active" doit être un booléen.',
            'is_published.boolean' => 'Le champ "is_published" doit être un booléen.',
            'is_archived.boolean' => 'Le champ "is_archived" doit être un booléen.',

            'visibility_scope.in' => 'La portée doit être "public", "internal" ou "department".',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'published_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',
        ];
    }
}
