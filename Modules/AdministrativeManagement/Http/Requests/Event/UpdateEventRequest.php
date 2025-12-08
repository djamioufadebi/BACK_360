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
    public function rules(): array
    {
        return [
            'attendance_sheet' => 'sometimes|nullable|array',
            'extra_participants' => 'sometimes|nullable|array',
            'actual_schedule' => 'sometimes|nullable',
            'document_path' => 'sometimes|nullable',

            'summary' => 'sometimes|required|string|max:500',
            'agenda_items' => 'sometimes|nullable|array',
            'agenda_items.*' => 'string',
            'decisions' => 'sometimes|nullable|array',
            'decisions.*' => 'string',
            'participants_list' => 'sometimes|nullable|array',
            'participants_list.*' => 'nullable|exists:employees,id',
            'satisfaction_rating' => 'sometimes|nullable|integer|between:1,5',
            'feedback_summary' => 'sometimes|nullable|string|max:1000',

            'follow_up_actions' => 'sometimes|nullable|array',
            'follow_up_actions.*.action' => 'nullable|string',
            'follow_up_actions.*.assignee_uuid' => 'nullable|string',
            'follow_up_actions.*.due_date' => 'nullable|string',

            'tags' => 'sometimes|nullable|array',
            'tags.*' => 'string',
            'participant_feedback' => 'sometimes|nullable|array',
            'participant_feedback.*' => 'string',
            'minutes_details' => 'sometimes|nullable|string',
            'action_items_status' => 'sometimes|nullable|array',
            'action_items_status.*' => 'string',
            'attendance_percentage' => 'sometimes|nullable|numeric',
            'trainer_feedback' => 'sometimes|nullable|array',
            'trainer_feedback.*' => 'string',
            'certification_results' => 'sometimes|nullable|array',
            'certification_results.*' => 'string',
            'training_evaluation' => 'sometimes|nullable|array',
            'training_evaluation.*' => 'string',
            'attendance_record' => 'sometimes|nullable|array',
            'attendance_record.*' => 'string',
            'speaker_feedback' => 'sometimes|nullable|array',
            'speaker_feedback.*' => 'string',
            'live_stream_metrics' => 'sometimes|nullable|array',
            'live_stream_metrics.*' => 'string',
            'guest_feedback' => 'sometimes|nullable|array',
            'guest_feedback.*' => 'string',
            'catering_review' => 'sometimes|nullable|string',
            'entertainment_rating' => 'sometimes|nullable|integer',
            'custom_report_data' => 'sometimes|nullable|array',
            'custom_report_data.*' => 'string',
            'additional_observations' => 'sometimes|nullable|array',
            'additional_observations.*' => 'string',

            'objective' => ['nullable'],
            'results' => ['nullable'],
            'recommandations' => ['nullable'],
            'proceedings' => ['nullable'],
            'difficulties' => ['nullable'],
            'evaluation' => ['nullable'],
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
