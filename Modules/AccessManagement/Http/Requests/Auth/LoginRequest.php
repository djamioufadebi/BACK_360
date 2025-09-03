<?php

namespace Modules\AccessManagement\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

                'email' => [ 'required','string', 'email', 'exists:users,email' ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#\$%^&*()_+{}\[\]:;<>,.?~\\/-]).*$/',
                ],
                'client_id' => 'required|exists:oauth_clients,id',
                'client_secret' => 'required|string',
            ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'L\'adresse mail est obligatoire',
            'email.email' => 'L\'adresse mail doit être valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.regex' => 'Le mot de passe doit contenir au moins une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial.',
            'email.exists' => 'Cette adresse email n\'est pas enregistrée dans notre système.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'client_id.required' => 'L\'id du client est obligatoire.',
            'client_id.exists' => 'L\'id du client n\'existe pas.',
            'client_secret.required' => 'La clé secrète du client est obligatoire.',
        ];
    }
}
