<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'last_name' => [],
            'first_name' => [],
            'phone1' => [],
            'phone2' => 'nullable|min:10|max:20',
            'email' => 'required|email|max:100',
            'address' => 'string|max:255',
            'type_client' => 'required|string|max:20',
            'ifu' => 'nullable|string|min:13|max:20',
            'rccm' => 'nullable|string|min:13|max:25',
            'country' => 'nullable|string|min:2|max:5',
            'social_reason' => 'nullable|string',
            'category' => 'required|string',
            'status' => 'nullable|boolean'
        ];

        // Si ce n’est pas une inscription via Google, le mot de passe est requis
        if (!$this->filled('google_id')) {
            $rules['password'] = [
                'required',
                'string',
                'min:12',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ];
        }

        return $rules;
    }

    public function withValidator(Validator $validator)
    {
        $validator->sometimes('phone1', 'required|min:10|max:20', function ($input) {
            // Si ce n'est pas une authentification Google, on rend le champ obligatoire
            return empty($input->google_id);
        });

        $validator->sometimes('last_name', 'required|string|min:3|max:50', function ($input) {
            return empty($input->google_id);
        });

        $validator->sometimes('first_name', 'required|string|min:3|max:50', function ($input) {
            return empty($input->google_id);
        });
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
            'password.regex' => 'Veuillez utiliser un mot de passe fort (12 Caractères au moins, Chiffres, Majuscules, Minuscules, Caractères spéciaux comme @-!-#).',
            'category.required' => 'Précisez si le client est une personne physique ou une personne morale'
        ];
    }
}
