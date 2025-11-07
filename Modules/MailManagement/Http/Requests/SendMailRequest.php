<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reference_code' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'reference_code.required' => 'Renseignez le Code de Référence avant de continuer.',
        ];
    }
}