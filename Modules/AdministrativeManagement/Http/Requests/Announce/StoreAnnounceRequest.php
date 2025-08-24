<?php

namespace Modules\AdministrativeManagement\Http\Requests\Announce;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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

    protected function prepareForValidation()
    {

        $this->merge([
            'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
            'is_archived' => filter_var($this->is_archived, FILTER_VALIDATE_BOOLEAN),
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:announces,title'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'string', 'in:low,medium,high'],
            'category' => ['nullable', 'string'],
            'visibility_scope' => ['nullable', 'string', 'in:public,internal,department'],
            'target_departments' => ['nullable', 'array'],
            'publish_at' => ['nullable'],
            'is_active' => ['nullable', 'boolean'],
            'expiration_date' => ['nullable', 'after_or_equal:publish_at'],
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
            'title.unique' => 'Le titre de l\'annonce doit être unique.',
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
}
