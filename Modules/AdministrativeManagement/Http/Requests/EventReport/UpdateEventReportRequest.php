<?php

namespace Modules\AdministrativeManagement\Http\Requests\EventReport;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEventReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('participants_uuid') && is_array($this->participants_uuid)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->participants_uuid)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'participants_list' => $employees,
            ]);
        }
    }

    public function rules(): array
    {
        return [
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
            'follow_up_actions.*' => 'string',
            'tags' => 'sometimes|nullable|array',
            'tags.*' => 'string',
            'document_path' => 'sometimes|nullable|file|mimes:pdf,doc,docx|max:10240',
            'attendance_sheet' => 'sometimes|nullable|file|mimes:pdf,doc,docx|max:10240',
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
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'summary.required' => 'Le résumé est requis.',
            'agenda_items.array' => 'Les points de l\'ordre du jour doivent être un tableau.',
            'agenda_items.*.string' => 'Chaque point de l\'ordre du jour doit être une chaîne de caractères.',
            'decisions.array' => 'Les décisions doivent être un tableau.',
            'decisions.*.string' => 'Chaque décision doit être une chaîne de caractères.',
            'participants_list.array' => 'La liste des participants doit être un tableau.',
            'participants_list.*.exists' => 'Un ou plusieurs participants ne sont pas valides.',
            'satisfaction_rating.between' => 'La note de satisfaction doit être entre 1 et 5.',
            'feedback_summary.max' => 'Le résumé de feedback ne doit pas dépasser 1000 caractères.',
            'follow_up_actions.array' => 'Les actions à suivre doivent être un tableau.',
            'follow_up_actions.*.string' => 'Chaque action à suivre doit être une chaîne de caractères.',
            'tags.array' => 'Les tags doivent être un tableau.',
            'tags.*.string' => 'Chaque tag doit être une chaîne de caractères.',
            'document_path.file' => 'Le document doit être un fichier valide.',
            'document_path.mimes' => 'Le document doit être un fichier PDF, DOC ou DOCX.',
            'document_path.max' => 'Le document ne doit pas dépasser 10Mo.',
            'attendance_sheet.file' => 'La feuille de présence doit être un fichier valide.',
            'attendance_sheet.mimes' => 'La feuille de présence doit être un fichier PDF, DOC ou DOCX.',
            'attendance_sheet.max' => 'La feuille de présence ne doit pas dépasser 10Mo.',
            'participant_feedback.*.string' => 'Le feedback des participants doit être une chaîne de caractères.',
            'minutes_details.string' => 'Le détail des minutes doit être une chaîne de caractères.',
            'action_items_status.*.string' => 'Le statut des actions doit être une chaîne de caractères.',
            'attendance_percentage.numeric' => 'Le pourcentage de présence doit être un nombre.',
            'trainer_feedback.*.string' => 'Le feedback du formateur doit être une chaîne de caractères.',
            'certification_results.*.string' => 'Le résultat de la certification doit être une chaîne de caractères.',
            'training_evaluation.*.string' => 'L\'évaluation du stage doit être une chaîne de caractères.',
            'attendance_record.*.string' => 'L\'enregistrement d\'assistance doit être une chaîne de caractères.',
            'speaker_feedback.*.string' => 'Le feedback des intervenants doit être une chaîne de caractères.',
            'live_stream_metrics.*.string' => 'Les métriques de diffusion en direct doivent être une chaîne de caractères.',
            'guest_feedback.*.string' => 'Le feedback des visiteurs doit être une chaîne de caractères.',
            'catering_review.string' => 'Le commentaire sur le repas doit être une chaîne de caractères.',
            'entertainment_rating.integer' => 'Le rating de l\'animation doit être un entier.',
            'custom_report_data.*.string' => 'Les données de rapport personnalisées doivent être une chaîne de caractères.',
            'additional_observations.*.string' => 'Les observations supplémentaires doivent être une chaîne de caractères.',
        ];
    }
}
