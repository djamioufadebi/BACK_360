<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool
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
            //'title' => ['nullable'],
            //'content' => ['nullable'],
            //'audience_type' => ['nullable', 'in:public,private'],
            // 'published_at' => ['nullable'],
            // 'is_published' => ['nullable', 'boolean'],
            // 'expiration_date' => ['nullable', 'after_or_equal:published_at'],
            // 'employees' => ['nullable', 'exists:employees,id'],
            // 'employees.*' => ['exists:employees,id'],
            // 'document_path' => ['nullable']
        ];
    }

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
            'employees.*.exists' => 'L\'employé spécifié n\'existe pas.',   
        ];
    }
}