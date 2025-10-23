<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'decision' => 'nullable|string',
            'return_to_president' => 'nullable|boolean'
            
        ];
    }

    public function messages(): array
    {
        return [
            'decision.string' => 'Le champ décision doit être une chaîne de caractères.',
            'return_to_president.boolean' => 'Le champ "return_to_president" doit être un booléen.',
        ];
    }
}