<?php

namespace Modules\VisitorManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMultipleVisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $visitors = $this->input('visitors');
        $ignore_id = $visitors ? $visitors->id : null;
        return [
            'visitors' => 'required|array',
            'visitors.*.full_name' => 'required|string|max:255',
            'visitors.*.email' => 'required|email|unique:visitors,email,'.$ignore_id,
            'visitors.*.phone' => 'nullable',
            'visitors.*.organization' => 'nullable',
            'visitors.*.identity_doc_type' => 'nullable',
            'visitors.*.identity_number' => 'nullable|unique:visitors,identity_number,'.$ignore_id,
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