<?php

namespace Modules\VisitorManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMultipleVisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visitors' => 'required|array',
            'visitors.*.full_name' => 'required|string|max:255',
            'visitors.*.email' => 'required|email|unique:visitors,email',
            'visitors.*.phone' => 'nullable',
            'visitors.*.organization' => 'nullable',
            'visitors.*.identity_doc_type' => 'nullable',
            'visitors.*.identity_number' => 'nullable|unique:visitors,identity_number',
        ];
    }

    public function messages()
    {
        return [
            'visitors.*.full_name.required' => 'Le nom est obligatoire.',
            'visitors.*.email.required' => 'L\'email est obligatoire.',
            'visitors.*.email.unique' => 'L\'email existe déjà.',
            'visitors.*.identity_number.unique' => 'Le numéro de document d\'identité existe déjà.',
        ];
    }
}