<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'observation' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'observation.required' => 'L\'observation est obligatoire.',
            'observation.string' => 'L\'observation doit être une chaîne de caractères.',
            'observation.max' => 'L\'observation ne peut pas contenir plus de 255 caractères.',
        ];
    }
}