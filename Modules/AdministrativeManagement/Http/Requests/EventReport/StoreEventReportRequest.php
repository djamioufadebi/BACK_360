<?php

namespace Modules\AdministrativeManagement\Http\Requests\EventReport;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEventReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'summary' => 'required|string',
            'agenda_items' => 'required|string',
            'decisions' => 'required|string',
            'participants_list' => 'required|string',
            'satisfaction_rating' => 'nullable|integer|between:1,10',
            'feedback_summary' => 'nullable|string',
            'follow_up_actions' => 'nullable|string',
            'tags' => 'nullable|string',
            'document_path' => 'nullable|file|mimes:pdf|max:10240',
            'attendance_sheet' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'summary.required' => 'Le résumé est requis.',
            'agenda_items.required' => 'Les points de l\'ordre du jour sont requis.',
            'decisions.required' => 'Les décisions sont requises.',
            'participants_list.required' => 'La liste des participants est requise.',
            'satisfaction_rating.between' => 'La note de satisfaction doit être entre 1 et 10.',
            'document_path.file' => 'Le document doit être un fichier valide.',
            'document_path.mimes' => 'Le document doit être un fichier PDF.',
            'document_path.max' => 'Le document ne doit pas dépasser 10Mo.',
            'attendance_sheet.file' => 'La feuille de présence doit être un fichier valide.',
            'attendance_sheet.mimes' => 'La feuille de présence doit être un fichier PDF.',
            'attendance_sheet.max' => 'La feuille de présence ne doit pas dépasser 10Mo.',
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
