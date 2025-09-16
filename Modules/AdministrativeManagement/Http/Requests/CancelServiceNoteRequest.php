<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelServiceNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           'observation' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'observation.required' => 'L\'observation est obligatoire.',
        ];
    }
}