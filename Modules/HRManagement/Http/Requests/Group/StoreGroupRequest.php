<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreGroupRequest extends FormRequest
{
       public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|unique:groups,name',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du groupe est requis.',
            'name.string' => 'Le nom du groupe doit être une chaîne de caractères.',
            'name.max' => 'Le nom du groupe ne peut pas dépasser 100 caractères.',
            'name.unique' => 'Un groupe avec ce nom existe déjà.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'created_by.required' => 'L\'ID de l\'utilisateur créateur est requis.',
            'created_by.exists' => 'L\'ID de l\'utilisateur créateur doit exister.',
        ];
    }

    public function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }

}
