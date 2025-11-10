<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransmitToAssistantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instructions' => ['nullable'],
            'priority'     => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'instructions.required' => 'Les instructions sont obligatoires.',
            'priority.required'      => 'La priorité doit être une valeur valide.',
        ];
    }
}