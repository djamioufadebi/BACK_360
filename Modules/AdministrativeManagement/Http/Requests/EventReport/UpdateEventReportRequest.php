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
        ];
    }

}
