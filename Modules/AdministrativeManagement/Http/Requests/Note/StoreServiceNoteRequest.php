<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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

    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'employees' => $employees,
            ]);
        }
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
            'audience_type' => ['nullable', 'string', 'in:public,private'],
            'published_at' => ['nullable'],
            'is_published' => ['nullable', 'boolean'],
            'expiration_date' => ['nullable', 'after_or_equal:published_at'],
            'employees' => ['nullable', 'array', 'required_if:audience_type,private', 'exists:employees,id'],
            'document_path' => ['nullable'],
            'employees.*' => ['exists:employees,id'],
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
            'published_at.required_if' => 'La date de publication est requise pour un audience_type "private".',
            'employees.required_if' => 'Les identifiants des employés sont requis pour un audience_type "private".',
            'employees.*.exists' => 'L\'employé spécifié n\'existe pas.',
        ];
    }
}
