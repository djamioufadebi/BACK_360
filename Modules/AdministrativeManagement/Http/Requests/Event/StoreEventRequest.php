<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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

    protected function prepareForValidation()
    {
        //employees et/ou host
        if ($this->has('employees') && is_array($this->employees) ) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')
                ->toArray();
            //$host = User::where('uuid', $this->host_uuid)->pluck('id')->first();

            $this->merge([
                'employees' => $employees,
                //'host_id' => $host,
                'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
                'is_archived' => filter_var($this->is_archived, FILTER_VALIDATE_BOOLEAN),
                'is_started' => filter_var($this->is_started, FILTER_VALIDATE_BOOLEAN),
                'is_published' => filter_var($this->is_published, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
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
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string'],
            'status' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable', 'after:start_time'],
            'duration_minutes' => ['nullable', 'integer'],
            'participants_limit' => ['nullable', 'integer'],
            'host_id' => ['nullable', 'integer', 'exists:users,id'],
            'event_tags' => ['nullable', 'array'],
            'employees' => ['nullable', 'array', 'exists:employees,id'],
            'employees.*' => ['integer'],
            'is_started' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_archived' => ['nullable', 'boolean'],
            'archived_at' => ['nullable'],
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
            'end_time.after' => 'La date de fin doit être après la date de début.',
            'duration_minutes.integer' => 'La durée doit être un nombre entier.',
            'participants_limit.integer' => 'La limite de participants doit être un nombre entier.',
            'host_id.exists' => 'L\'hôte spécifié n\'existe pas.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'event_tags.array' => 'Les tags de l\'événement doivent être un tableau.',
            'event_tags.*.string' => 'Chaque tag doit être une chaîne de caractères.',
            'employees.exists' => 'Un ou plusieurs employés n\'existent pas.'
        ];
    }
}
