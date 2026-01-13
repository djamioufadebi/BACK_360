<?php

namespace Modules\HRManagement\Http\Requests\Employee;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\HRManagement\Entities\Department;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $department_id = Department::where('uuid', $this->input('department_uuid'))->value('id');

        if (!$department_id) {
            throw new ModelNotFoundException("Département non trouvé");
        }

        $this->merge([
            'department_id' => $department_id,
            'system_access' => filter_var($this->system_access, FILTER_VALIDATE_BOOLEAN),
            'active' => filter_var($this->active, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        return [
            'department_id' => 'required|exists:departments,id',
            'matricule' => 'nullable|string|max:100|unique:employees,matricule',
            'cnss_number' => 'nullable|string|max:100|unique:employees,cnss_number',
            'last_name' => 'required|string|max:30',
            'first_name' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:employees,email',
            'phone' => 'required|unique:employees,phone',
            'ifu' => 'nullable|string|max:50|unique:employees,ifu',
            'marital_status' => 'nullable',
            'sex' => 'nullable|in:M,F',
            'address' => 'nullable|string',
            'seniority' => 'nullable',
            //fichier
            'picture_path' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nationality' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:100',
            'active' => 'required|boolean',
            'system_access' => 'nullable|boolean',
            'roles' => 'required_if:system_access,true|array',
            'roles.*' => 'exists:roles,name',
            'birthday' => 'nullable|before:today|after:1900-01-01',
            'is_responsible' => 'nullable|boolean',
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
            'phone.required' => 'Le numéro de téléphone est obligatoire.',

            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.string' => 'Le matricule doit être une chaîne de caractères.',
            'matricule.max' => 'Le matricule ne doit pas dépasser 100 caractères.',

            'matricule.unique' => 'Ce matricule est déjà utilisé.',
            'picture_path.required' => 'La photo est obligatoire.',
            'picture_path.mimes' => 'La photo doit être une image.',

            'picture_path.max' => 'La photo ne doit pas dépasser 2048 kilo-octets.',
            'picture_path.file' => 'La photo doit être un fichier.',
            'picture_path.max' => 'La photo ne doit pas dépasser 2048 kilo-octets.',
            

            'roles.required' => 'Le rôle est obligatoire si l\'accès au système est activé.',
            'roles.*.exists' => 'Le rôle n\'existe pas.',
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
            'birthday.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'birthday.after' => 'La date de naissance doit être postérieure au 1er janvier 1900.',
        ];
    }

}
