<?php

namespace Modules\AdministrativeManagement\Http\Requests\Announce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAnnounceRequest extends FormRequest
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
            'priority' => ['required', 'string', 'in:low,medium,high'], // Ajout de 'required' et contrainte 'in'
            'category' => ['nullable', 'string'], // Ajout de 'required'
            'visibility_scope' => ['nullable', 'string', 'in:public,internal,department'], // Ajout de 'required' et contrainte 'in'
            'target_departments' => ['nullable', 'array'],
            'publish_at' => ['nullable', 'date'], // Ajout de 'required'
            'expiration_date' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_archived' => ['nullable', 'boolean'],
            'file_path' => ['nullable', 'string'],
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
            'priority.required' => 'Le champ priorité est requis.',
            'priority.in' => 'La priorité doit être "low", "medium" ou "high".',
            'category.required' => 'Le champ catégorie est requis.',
            'visibility_scope.required' => 'Le champ portée est requis.',
            'visibility_scope.in' => 'La portée doit être "public", "internal" ou "department".',
            'target_departments.array' => 'Les départements cibles doivent être un tableau.',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'publish_at.date' => 'La date de publication doit être une date valide.',
            'expiration_date.date' => 'La date d\'expiration doit être une date valide.',
            'target_departments.*.string' => 'Chaque département cible doit être une chaîne de caractères.',
            'published_by.required' => 'Le champ utilisateur publiant est requis.',
            'published_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Les données fournies ne sont pas valides.',
            'errors' => $validator->errors(),
        ], 422));
    }

}
