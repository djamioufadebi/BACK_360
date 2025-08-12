<?php

namespace Modules\AdministrativeManagement\Http\Requests;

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
        return $this->user()->can('create', \Modules\AdministrativeManagement\Entities\Announce::class);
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
            'priority' => ['required', 'string'],
            'category' => ['required', 'string'],
            'visibility_scope' => ['required', 'string'],
            'target_departments' => ['nullable', 'array'],
            'published_by' => ['required', 'integer', 'exists:users,id'],
            'publish_at' => ['required', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_archived' => ['nullable', 'boolean'],
            'file_path' => ['nullable', 'string'],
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
            'title.required' => 'Le champ titre est requis.',
            'priority.in' => 'La priorité doit être "low", "medium" ou "high".',
            'visibility_scope.in' => 'La portée doit être "public", "internal" ou "department".',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'published_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',
        ];
    }
}
