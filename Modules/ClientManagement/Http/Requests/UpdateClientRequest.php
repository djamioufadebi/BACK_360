<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'last_name' => 'required|string|min:3|max:50',
            'first_name' => 'required|string|min:3|max:50',
            'phone1' => 'required|min:10|max:20',
            'phone2' => 'nullable|min:10|max:20',
            'address' => 'string|max:255',
            'ifu' => 'nullable|string|min:13|max:20',
            'rccm' => 'nullable|string|min:13|max:25',
            'country' => 'nullable|string|min:2|max:5',
            'social_reason' => 'nullable|string',
        ];

        return $rules;
    }

  
    public function messages(): array
    {
        return [
            'last_name.required' => 'Le nom est obligatoire.',
            'last_name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'last_name.max' => 'Le nom doit contenir au plus 30 caractères.',
            'last_name.string' => 'Le nom doit être une chaine de caractères.',
            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'first_name.max' => 'Le nom doit contenir au plus 30 caractères.',
            'first_name.string' => 'Le prénom doit être une chaine de caractères.',
            'phone1.required' => 'Le numéro de téléphone principal est obligatoire.',
            'phone1.min' => 'Le numéro de téléphone doit contenir au moins 10 caractères.',
            'phone1.max' => 'Le numéro de téléphone doit contenir au plus 20 caractères.',
            'phone2.min' => 'Le numéro de téléphone doit contenir au moins 10 caractères.',
            'phone2.max' => 'Le numéro de téléphone doit contenir au plus 20 caractères.',
            'email.required' => 'Adresse mail obligatoire.',
            'email.email' => 'L\'adresse mail doit être valide.',
            'email.unique' => 'L\'adresse mail est déjà utilisée.',
            'type_client.required' => 'Le type de client obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.regex' => 'Veuillez utiliser un mot de passe fort (8 Caractères au moins, Chiffres, Majuscules, Minuscules, Caractères spéciaux comme @-!-#).',

        ];
    }
}