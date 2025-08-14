<?php

namespace Modules\HRManagement\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

        public function rules(): array
        {
           $employeeId = $this->employee ? $this->employee->id : null;
        return [
            'last_name' => 'nullable|string|max:50',
            'first_name' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'email' => 'nullable|email|unique:employees,email,' . $employeeId . '|unique:users,email,' . ($this->employee->user?->id ?? ''),
            'department_uuid' => 'required|exists:departments,uuid',
            'matricule' => 'nullable|string|max:20|unique:employees,matricule,' . $employeeId,
            'cnss_number' => 'nullable|string|max:20|unique:employees,cnss_number,' . $employeeId,
            'ifu' => 'nullable|string|max:20|unique:employees,ifu,' . $employeeId,
            'marital_status' => 'nullable',
            'sex' => 'nullable|in:M,F',
            'address' => 'nullable|string|max:255',
            'seniority' => 'nullable|date',
            'picture_path' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:100',
            'active' => 'nullable|boolean',
            'system_access' => 'nullable|boolean',
        ];
        }

    /**
     * Obtient les messages d'erreur personnalisés pour les règles de validation.
     *
     * @return array
     */
    public function messages(): array
    {
        return [

            'department_uuid.required' => 'Le département est obligatoire.',
            'department_uuid.exists' => 'Le département sélectionné n\'existe pas.',

            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.string' => 'Le matricule doit être une chaîne de caractères.',
            'matricule.max' => 'Le matricule ne doit pas dépasser 100 caractères.',
            'matricule.unique' => 'Ce matricule est déjà utilisé.',

            'cnss_number.required' => 'Le numéro CNSS est obligatoire.',
            'cnss_number.string' => 'Le numéro CNSS doit être une chaîne de caractères.',
            'cnss_number.max' => 'Le numéro CNSS ne doit pas dépasser 100 caractères.',
            'cnss_number.unique' => 'Ce numéro CNSS est déjà utilisé.',

            'last_name.required' => 'Le nom est obligatoire.',
            'last_name.string' => 'Le nom doit être une chaîne de caractères.',
            'last_name.max' => 'Le nom ne doit pas dépasser 30 caractères.',

            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.string' => 'Le prénom doit être une chaîne de caractères.',
            'first_name.max' => 'Le prénom ne doit pas dépasser 50 caractères',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse valide.',
            'email.max' => 'L\'email ne doit pas dépasser 100 caractères.',
            'email.unique' => 'Cet email est déjà utilisé',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 30 caractères.',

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
            'system_access.boolean' => 'L\'accès système doit être un booléen (true/false).',
            'birthday.date' => 'La date de naissance doit être une date valide.',
            'birthday.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'birthday.after' => 'La date de naissance doit être postérieure au 1er janvier 1900.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'updated_by.exists' => 'L\'utilisateur modificateur n\'existe pas.',

        ];
    }

    public function failedValidation(Validator $validator)
    {

        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }

}
