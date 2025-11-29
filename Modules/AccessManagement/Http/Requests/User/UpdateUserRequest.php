<?php

namespace Modules\AccessManagement\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        // Si $user est null (par exemple, pendant la génération de documentation),
        // $ignoreId sera null, ce qui est géré correctement par Rule::unique()->ignore().
        $ignore_id = $user ? $user->id : null;
        return [
            'last_name' => 'required|string|min:3|max:30',
            'first_name' => 'required|string|min:3|max:50',
            'email' => [
                 'nullable',
                'email',
                 Rule::unique('users', 'email')->ignore($ignore_id),
             ],
            // 'phone' => 'nullable|min:10|max:20',
            // 'birthday' => 'nullable|before:today|after:1900-01-01',
            // 'email' => [
            //     'required',
            //     'email',
            //     'max:100',
            //     Rule::unique('users', 'email')->ignore($ignore_id),
            // ],
            'roles' => 'required',
            'email_verified_at' => 'nullable'
        ];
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
            'phone.required' => 'Le numéro de téléphone principal est obligatoire.',
            'phone.min' => 'Le numéro de téléphone doit contenir au moins 10 caractères.',
            'phone.max' => 'Le numéro de téléphone doit contenir au plus 20 caractères.',
            'email.required' => 'Adresse mail obligatoire.',
            'email.email' => 'L\'adresse mail doit être valide.',
            'email.unique' => 'L\'adresse mail est déjà utilisée.',
        ];
    }
}
