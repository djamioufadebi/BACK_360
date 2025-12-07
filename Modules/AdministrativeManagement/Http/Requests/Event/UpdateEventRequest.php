<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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


    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')
                ->toArray();

            $hostId = null;
            if ($this->has('host_uuid') && isset($this->host_uuid) && !empty($this->host_uuid)) {
                $hostId = User::where('uuid', $this->host_uuid)->pluck('id')->first();
            }

            $trainerId = null;
            if ($this->has('trainer_uuid') && isset($this->trainer_uuid) && !empty($this->trainer_uuid)) {
                $trainerId = User::where('uuid', $this->trainer_uuid)->pluck('id')->first();
            }

            $this->merge([
                'employees' => $employees,
                'host_id' => $hostId,
                'trainer_id' => $trainerId,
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
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'in:meeting,training,conference_communication,sensibilisation,general_assembly,party,others'],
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
            'archived_by' => ['nullable', 'integer', 'exists:users,id'],
            'trainer_id' => ['nullable', 'integer', 'exists:users,id'],
            'agenda' => ['nullable', 'string'],
            'decision_points' => ['nullable', 'string'],
            'course_materials' => ['nullable', 'string'],
            'duration_hours' => ['nullable', 'integer'],
            'speakers' => ['nullable', 'string'],
            'registration_link' => ['nullable', 'string'],
            'venue_details' => ['nullable', 'string'],
            'theme' => ['nullable', 'string'],
            'catering_provider' => ['nullable', 'string'],
            'custom_fields' => ['nullable', 'array'],
            'organization' => ['nullable', 'string', 'RequiredIf:type,conference_communication'],

            'feedback_link' => ['nullable', 'string'],
            'external_moderator' => ['nullable', 'array'],
            'external_participants' => ['nullable', 'array'],
            'external_trainer' => ['nullable', 'array'],
            'agenda_items' => ['nullable', 'array'],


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
            'employees.exists' => 'Un ou plusieurs employé(s) n\'existent pas.',
            'trainer_id.exists' => 'Le formateur spécifié n\'existe pas.',
            'organization.required_if' => 'Le champ organisation est requis si le type est Communication.',
        ];
    }
}
