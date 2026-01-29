<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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
            'title' => ['nullable'],
            'content' => ['nullable'],
            'audience_type' => ['nullable', 'string', 'in:public,private'],
            'published_at' => ['nullable'],
            'is_published' => ['nullable', 'boolean'],
            'expiration_date' => ['nullable', 'after_or_equal:published_at'],
            'employees' => ['nullable', 'array', 'exists:employees,id', 'required_if:audience_type,private'],
            'employees.*' => ['exists:employees,id'],
            'document_path' => ['nullable']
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
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'title.required' => 'Le titre est requis.',
            'content.max' => 'Le contenu ne doit pas dépasser 255 caractères.',
            'content.required' => 'Le contenu est requis.',
            'audience_type.in' => 'Le type d\'audience doit être "public", "private".',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à la date de publication.',
            'published_at.required_if' => 'La date de publication est requise pour un audience_type "private".',
            'created_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',
            'employees.*.exists' => 'L\'employé spécifié n\'existe pas.',   
            'employees_to_remove.*.exists' => 'L\'employé à retirer n\'existe pas.',
            'employees.required_if' => 'Les employés sont requis pour une note de type privé.',
        ];
    }
}
