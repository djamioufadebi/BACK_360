<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEventReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'summary' => ['required', 'string', 'max:255'],
            'agenda_items' => ['required', 'string'],
            'decisions' => ['required', 'string'],
            'participants_list' => ['required', 'string'],
            'satisfaction_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'feedback_summary' => ['nullable', 'string', 'max:255'],
            'follow_up_actions' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
            'document_path' => 'nullable|file|mimes:pdf|max:10240',
            'attendance_sheet' => 'nullable|file|mimes:pdf|max:10240',
            'status' => ['nullable', 'string']
        ];
    }

    public function messages(): array
    {
        return [
            'summary.required' => 'Le résumé est requis.',
            'agenda_items.required' => 'Les points de l\'ordre du jour sont requis.',
            'decisions.required' => 'Les décisions sont requises.',
            'participants_list.required' => 'La liste des participants est requise.',
            'satisfaction_rating.integer' => 'La note de satisfaction doit être un entier.',
            'feedback_summary.string' => 'Le résumé des retours doit être une chaîne de caractères.',
            'follow_up_actions.string' => 'Les actions à suivre doivent être une chaîne de caractères.',
            'tags.string' => 'Les tags doivent être une chaîne de caractères.',
            'document_path.string' => 'Le chemin du document doit être une chaîne de caractères.',
            'attendance_sheet.string' => 'Le feuille de présence doit être une chaîne de caractères.',
            'document_path.mimes' => 'Le document doit être un fichier PDF.',
            'attendance_sheet.mimes' => 'Le feuille de présence doit être un fichier PDF.',
            'document_path.max' => 'Le document doit être inférieur à 10 Mo.',
            'attendance_sheet.max' => 'Le feuille de présence doit être inférieur à 10 Mo.',
            'status.string' => 'Le statut doit être une chaîne de caractères.',
            'status.in' => 'Le statut doit être "draft", "published" ou "completed".',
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
