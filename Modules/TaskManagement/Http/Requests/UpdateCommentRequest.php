<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Le champ body est obligatoire.',
        ];
    }
}