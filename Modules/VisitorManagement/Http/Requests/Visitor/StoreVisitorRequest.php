<?php

namespace Modules\VisitorManagement\Http\Requests\Visitor;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:visitors,email',
            'phone' => 'nullable',
            'organization' => 'nullable',
            'identity_doc_type' => 'nullable',
            'identity_number' => 'nullable|unique:visitors,identity_number',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'L\'email existe déjà.',
            'identity_number.unique' => 'Le numéro de document d\'identité existe déjà.',
        ];
    }
}