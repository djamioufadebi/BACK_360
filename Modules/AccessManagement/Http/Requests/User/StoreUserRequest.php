<?php

namespace Modules\AccessManagement\Http\Requests\User;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'last_name' => 'required|string|min:3|max:30',
            'first_name' => 'required|string|min:3|max:50',
            'phone' => 'required|min:10|max:20',
            'birthday' => 'nullable|before:today|after:1900-01-01',
            'email' => 'required|email|unique:users|max:100',
            'department_uuid' => 'required',
            'roles' => 'required',
            'email_verified_at' => 'nullable',

            // Champs supplémentaires de l'employé
            'matricule' => 'required|string|max:100|unique:employees,matricule',
            'cnss_number' => 'required|string|max:100|unique:employees,cnss_number',
            'ifu' => 'required|string|max:50|unique:employees,ifu',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'sex' => 'nullable|in:M,F',
            'address' => 'nullable|string',
            'seniority' => 'nullable|date',
            'picture_path' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:100',
            'active' => 'required|boolean',
            'system_access' => 'required|boolean'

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
            'roles.required' => 'Sélectionnez le(s) rôle(s).',
            'department_uuid.required' => 'Le département est obligatoire.',

            // Messages pour les champs de l'employé
            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.string' => 'Le matricule doit être une chaîne de caractères.',
            'matricule.max' => 'Le matricule ne doit pas dépasser 100 caractères.',
            'matricule.unique' => 'Ce matricule est déjà utilisé.',
            'cnss_number.required' => 'Le numéro CNSS est obligatoire.',
            'cnss_number.string' => 'Le numéro CNSS doit être une chaîne de caractères.',
            'cnss_number.max' => 'Le numéro CNSS ne doit pas dépasser 100 caractères.',
            'cnss_number.unique' => 'Ce numéro CNSS est déjà utilisé.',
            'ifu.required' => 'Le numéro IFU est obligatoire.',
            'ifu.string' => 'Le numéro IFU doit être une chaîne de caractères.',
            'ifu.max' => 'Le numéro IFU ne doit pas dépasser 50 caractères.',
            'ifu.unique' => 'Ce numéro IFU est déjà utilisé.',
            'marital_status.in' => 'Le statut marital doit être : single, married, divorced, ou widowed.',
            'sex.in' => 'Le sexe doit être M ou F.',
            'address.string' => 'L\'adresse doit être une chaîne de caractères.',
            'seniority.date' => 'L\'ancienneté doit être une date valide.',
            'picture_path.string' => 'Le chemin de la photo doit être une chaîne de caractères.',
            'picture_path.max' => 'Le chemin de la photo ne doit pas dépasser 255 caractères.',
            'nationality.string' => 'La nationalité doit être une chaîne de caractères.',
            'nationality.max' => 'La nationalité ne doit pas dépasser 50 caractères.',
            'contact_person.string' => 'La personne à contacter doit être une chaîne de caractères.',
            'contact_person.max' => 'La personne à contacter ne doit pas dépasser 100 caractères.',
            'active.required' => 'Le statut actif est obligatoire.',
            'active.boolean' => 'Le statut actif doit être un booléen (true/false).',
            'system_access.required' => 'L\'accès système est obligatoire.',
            'system_access.boolean' => 'L\'accès système doit être un booléen (true/false).'
        ];
    }

    public function failedValidation(Validator $validator)
    {
        Log::error('Validation échouée pour StoreUserRequest', [
        'input' => $this->all(),
        'errors' => $validator->errors()->toArray(),
    ]);
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }
}
