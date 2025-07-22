<?php

namespace Modules\AccessManagement\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|max:100|exists:users,email' 
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être un format valide.',
            'email.exists' => 'Aucun utilisateur n\'est enregistré avec cette adresse mail.',
            'email.max' => 'L\'adresse email doit contenir au plus :max caractères.',
        ];
    }
}