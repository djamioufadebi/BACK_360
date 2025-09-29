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
        ];
    }

    public function messages(): array
    {
        return [
            'decision.string' => 'Le champ décision doit être une chaîne de caractères.',
        ];
    }
}