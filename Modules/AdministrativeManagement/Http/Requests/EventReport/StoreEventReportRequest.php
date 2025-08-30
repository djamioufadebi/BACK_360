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
            'summary.required' => 'Le résumé est requis.',
            'agenda_items.required' => 'Les points de l\'ordre du jour sont requis.',
            'decisions.required' => 'Les décisions sont requises.',
            'participants_list.array' => 'La liste des participants doit être un tableau.',
            'satisfaction_rating.between' => 'La note de satisfaction doit être entre 1 et 5.',
            'feedback_summary.max' => 'Le résumé de feedback ne doit pas dépasser 1000 caractères.',
            'follow_up_actions.array' => 'Les actions à suivre doivent être un tableau.',
            'follow_up_actions.*.max' => 'Chaque action à suivre ne doit pas dépasser 255 caractères.',
            'tags.array' => 'Les tags doivent être un tableau.',
            'tags.*.max' => 'Chaque tag ne doit pas dépasser 50 caractères.',
            'document_path.file' => 'Le document doit être un fichier valide.',
            'document_path.mimes' => 'Le document doit être un fichier PDF.',
            'document_path.max' => 'Le document ne doit pas dépasser 10Mo.',
            'attendance_sheet.file' => 'La feuille de présence doit être un fichier valide.',
            'attendance_sheet.mimes' => 'La feuille de présence doit être un fichier PDF ou Word.',
            'attendance_sheet.max' => 'La feuille de présence ne doit pas dépasser 10Mo.',
        ];
    }

}
