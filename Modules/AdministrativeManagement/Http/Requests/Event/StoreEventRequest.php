<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type' => ['required', 'string'],
            'status' => ['required', 'string'],
            'location' => ['required', 'string'],
            'start_time' => ['nullable', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'duration_minutes' => ['nullable', 'integer'],
            'participants_limit' => ['nullable', 'integer'],
            'host_id' => ['nullable', 'integer', 'exists:users,id'],
            'event_tags' => ['nullable', 'array'],
            'employee_uuids' => ['nullable', 'array', 'exists:employees,uuid'],
            'employee_uuids.*' => ['string'],
            'is_started' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_archived' => ['nullable', 'boolean'],
            'archived_at' => ['nullable', 'date'],
            'archived_by' => ['nullable', 'integer', 'exists:employees,id']
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'Le champ titre est requis.',
            'type.in' => 'Le type doit être "meeting" ou "training".',
            'status.in' => 'Le statut doit être "draft", "published" ou "completed".',
            'location.required' => 'Le champ lieu est requis.',
            'start_time.required' => 'Le champ date de début est requis.',
            'end_time.required' => 'Le champ date de fin est requis.',
            'duration_minutes.integer' => 'La durée doit être un nombre entier.',
            'participants_limit.integer' => 'La limite de participants doit être un nombre entier.',

            'host_id.exists' => 'L\'hôte spécifié n\'existe pas.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'event_tags.array' => 'Les tags de l\'événement doivent être un tableau.',
            'event_tags.*.string' => 'Chaque tag doit être une chaîne de caractères.',
            'employee_uuids.array' => 'Les IDs des employés doivent être fournis sous forme de tableau.',
            'employee_uuids.exists' => 'Un ou plusieurs employés n\'existent pas.',
            'employee_uuids.*.integer' => 'Chaque ID d\'employé doit être un entier.',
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
