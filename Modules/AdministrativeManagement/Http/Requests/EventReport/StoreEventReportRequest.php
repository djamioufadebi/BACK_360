<?php

namespace Modules\AdministrativeManagement\Http\Requests\EventReport;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEventReportRequest extends FormRequest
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
            'summary' => 'required|string|max:500',
            'agenda_items' => 'nullable|array',
            'agenda_items.*' => 'string',
            'decisions' => 'nullable|array',
            'decisions.*' => 'string',
            'participants_list' => 'nullable|array',
            'participants_list.*' => 'nullable|exists:employees,id',
            'satisfaction_rating' => 'nullable',
            'feedback_summary' => 'nullable|string|max:1000',
            'follow_up_actions' => 'nullable|array',
            'follow_up_actions.*' => 'string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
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
            'summary.required' => 'Le résumé est requis.',
            'agenda_items.required' => 'Les points de l\'ordre du jour sont requis.',
            'decisions.required' => 'Les décisions sont requises.',
            'participants_list.array' => 'La liste des participants doit être un tableau.',
            'satisfaction_rating.between' => 'La note de satisfaction doit être entre 1 et 5.',
            'feedback_summary.max' => 'Le résumé de feedback ne doit pas dépasser 1000 caractères.',
            'follow_up_actions.array' => 'Les actions à suivre doivent être un tableau.',
            'tags.array' => 'Les tags doivent être un tableau.',
            'document_path.file' => 'Le document doit être un fichier valide.',
            'document_path.mimes' => 'Le document doit être un fichier PDF.',
            'document_path.max' => 'Le document ne doit pas dépasser 10Mo.',
            'attendance_sheet.file' => 'La feuille de présence doit être un fichier valide.',
            'attendance_sheet.mimes' => 'La feuille de présence doit être un fichier PDF ou Word.',
            'attendance_sheet.max' => 'La feuille de présence ne doit pas dépasser 10Mo.',

            'participant_feedback.*.string' => 'Le feedback des participants doit être une chaîne de caractères.',
            'minutes_details.string' => 'Le détail des minutes doit être une chaîne de caractères.',
            'action_items_status.*.string' => 'Le statut des actions doit être une chaîne de caractères.',
            'attendance_percentage.integer' => 'Le pourcentage de présence doit être un entier.',
            'trainer_feedback.*.string' => 'Le feedback du formateur doit être une chaîne de caractères.',
            'certification_results.*.string' => 'Le résultat de la certification doit être une chaîne de caractères.',
            'training_evaluation.*.string' => 'L\'évaluation du stage doit être une chaîne de caractères.',
            'attendance_record.*.string' => 'Le enregistrement d\'assistance doit être une chaîne de caractères.',
            'speaker_feedback.*.string' => 'Le feedback des intervenants doit être une chaîne de caractères.',
            'live_stream_metrics.*.string' => 'Les métriques de diffusion en direct doit être une chaîne de caractères.',
            'guest_feedback.*.string' => 'Le feedback des visiteurs doit être une chaîne de caractères.',
            'catering_review.string' => 'Le commentaire sur le repas doit être une chaîne de caractères.',
            'entertainment_rating.integer' => 'Le rating de l\'animation doit être un entier.',
            'custom_report_data.*.string' => 'Les données de rapport personnalisées doit être une chaîne de caractères.',
            'additional_observations.*.string' => 'Les observations supplémentaires doit être une chaîne de caractères.',

        ];
    }

}
