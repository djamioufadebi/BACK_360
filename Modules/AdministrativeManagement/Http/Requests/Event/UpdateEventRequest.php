<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEventRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'start_time' => ['nullable', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'duration_minutes' => ['nullable', 'integer'],
            'participants_limit' => ['nullable', 'integer'],
            'host_id' => ['nullable', 'integer', 'exists:users,id'],
            'event_tags' => ['nullable', 'array'],
            'created_by' => ['nullable', 'integer', 'exists:users,id'],
            'employee_ids' => ['nullable', 'array', 'exists:employees,id'],
            'employee_ids.*' => ['integer'],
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
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'type.in' => 'Le type doit être "meeting" ou "training".',
            'status.in' => 'Le statut doit être "draft", "published" ou "completed".',
            'end_time.after' => 'La date de fin doit être postérieure à la date de début.',
            'host_id.exists' => 'L\'hôte spécifié n\'existe pas.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'event_tags.array' => 'Les tags de l\'événement doivent être un tableau.',
            'employee_ids.array' => 'Les IDs des employés doivent être fournis sous forme de tableau.',
            'employee_ids.exists' => 'Un ou plusieurs IDs d\'employés n\'existent pas.',
            'employee_ids.*.integer' => 'Chaque ID d\'employé doit être un entier.',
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
