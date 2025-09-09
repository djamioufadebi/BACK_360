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
            'summary' => '  nullable|string|max:500',
            'agenda_items' => 'nullable|array',
            'agenda_items.*' => 'string|max:255',
            'decisions' => 'nullable|array',
            'decisions.*' => 'string|max:255',
            'participants_list' => 'nullable|array',
            'participants_list.*' => 'nullable|exists:employees,id',
            'satisfaction_rating' => 'nullable',
            'feedback_summary' => 'nullable|string|max:1000',
            'follow_up_actions' => 'nullable|array',
            'follow_up_actions.*' => 'string|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'document_path' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'attendance_sheet' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'participant_feedback' => 'nullable|array',
            'participant_feedback.*' => 'string',
            'minutes_details' => 'nullable|string',
            'action_items_status' => 'nullable|array',
            'action_items_status.*' => 'string',
            'attendance_percentage' => 'nullable',
            'trainer_feedback' => 'nullable|array',
            'trainer_feedback.*' => 'string',
            'certification_results' => 'nullable|array',
            'certification_results.*' => 'string',
            'training_evaluation' => 'nullable|array',
            'training_evaluation.*' => 'string',
            'attendance_record' => 'nullable|array',
            'attendance_record.*' => 'string',
            'speaker_feedback' => 'nullable|array',
            'speaker_feedback.*' => 'string',
            'live_stream_metrics' => 'nullable|array',
            'live_stream_metrics.*' => 'string',
            'guest_feedback' => 'nullable|array',
            'guest_feedback.*' => 'string',
            'catering_review' => 'nullable|string',
            'entertainment_rating' => 'nullable',
            'custom_report_data' => 'nullable|array',
            'custom_report_data.*' => 'string',
            'additional_observations' => 'nullable|array',
            'additional_observations.*' => 'string',
        ];
    }

    public function messages(): array
    {
        return [
            'summary.max' => 'Le résumé ne doit pas dépasser 500 caractères.',
            'satisfaction_rating.integer' => 'La note de satisfaction doit être un entier.',
            'feedback_summary.string' => 'Le résumé des retours doit être une chaîne de caractères.',
            'follow_up_actions.string' => 'Les actions à suivre doivent être une chaîne de caractères.',
            'tags.string' => 'Les tags doivent être une chaîne de caractères.',
            'participants_list.array' => 'La liste des participants doit être un tableau.',
            'participants_list.*.exists' => 'Un des participants n\'existe pas.',
            'document_path.string' => 'Le chemin du document doit être une chaîne de caractères.',
            'attendance_sheet.string' => 'Le feuille de présence doit être une chaîne de caractères.',
            'document_path.mimes' => 'Le document doit être au format PDF ou Word.',
            'attendance_sheet.mimes' => 'Le feuille de présence doit être au format PDF ou Word.',
            'document_path.max' => 'Le document doit être inférieur à 10 Mo.',
            'attendance_sheet.max' => 'Le feuille de présence doit être inférieur à 10 Mo.',
            'participant_feedback.*' => 'Le feedback des participants doit être une chaîne de caractères.',
            'minutes_details.string' => 'Le détails des minutes doit être une chaîne de caractères.',
            'action_items_status.*' => 'Le statut des actions doit être une chaîne de caractères.',
            'attendance_percentage.integer' => 'Le pourcentage de présence doit être un entier.',
            'trainer_feedback.*' => 'Le feedback du formateur doit être une chaîne de caractères.',
            'certification_results.*' => 'Le résultat de la certification doit être une chaîne de caractères.',
            'training_evaluation.*' => 'L\'évaluation du stage doit être une chaîne de caractères.',
            'attendance_record.*' => 'Le enregistrement d\'assistance doit être une chaîne de caractères.',
            'speaker_feedback.*' => 'Le feedback des intervenants doit être une chaîne de caractères.',
            'live_stream_metrics.*' => 'Les métriques de diffusion en direct doit être une chaîne de caractères.',
            'guest_feedback.*' => 'Le feedback des invités doit être une chaîne de caractères.',
            'catering_review.string' => 'La revue du repas doit être une chaîne de caractères.',

            ];
    }

}
