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
            'priority' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'visibility_scope' => ['nullable', 'string'],
            'target_departments' => ['nullable', 'array'],
            'published_by' => ['nullable', 'integer', 'exists:users,id'],
            'publish_at' => ['nullable', 'date'],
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
            'priority.in' => 'La priorité doit être "low", "medium" ou "high".',
            'category.in' => 'La catégorie doit être une chaîne de caractères.',

            'visibility_scope.in' => 'La portée doit être "public", "internal" ou "department".',
            'target_departments.array' => 'Les départements cibles doivent être un tableau.',

            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'publish_at.date' => 'La date de publication doit être une date valide.',
            'expiration_date.date' => 'La date d\'expiration doit être une date valide.',
            'target_departments.*.string' => 'Chaque département cible doit être une chaîne de caractères.',
            'published_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',

        ];
    }

}
