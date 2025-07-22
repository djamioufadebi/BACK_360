<?php

namespace Modules\AccessManagement\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

  
    public function rules(): array
    {
        return [
            'email' => 'required|exists:users,email',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'L\'adresse mail est obligatoire.',
            'email.exists' => 'Cette adresse mail n\'existe pas dans le système.'
        ];
    }
}
