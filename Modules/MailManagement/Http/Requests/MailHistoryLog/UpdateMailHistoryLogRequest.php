<?php

namespace Modules\MailManagement\Http\Requests\MailHistoryLog;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMailHistoryLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action' => 'nullable|string',
            'details' => 'nullable|array',
            'remarks' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'action.required' => 'L\'action est obligatoire.'
        ];
    }
}