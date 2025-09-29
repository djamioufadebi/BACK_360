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
            'reason' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'reason.string' => 'Le champ raison doit être une chaîne de caractères.',
        ];
    }
}