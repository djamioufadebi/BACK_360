<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEventReportRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'summary' => ['nullable', 'string'],
            'agenda_items' => ['nullable', 'array'],
            'decisions' => ['nullable', 'array'],
            'participants_list' => ['nullable', 'array'],
            'satisfaction_rating' => ['nullable', 'integer', 'between:1,5'],
            'feedback_summary' => ['nullable', 'string'],
            'follow_up_actions' => ['nullable', 'array'],
            'tags' => ['nullable', 'array'],
            'document_path' => ['nullable', 'string'],
            'attendance_sheet' => ['nullable', 'string'],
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
            'satisfaction_rating.between' => 'La note de satisfaction doit être entre 1 et 5.',
            'created_by.exists' => 'L\'utilisateur spécifié n\'existe pas.',
            'document_path.string' => 'Le chemin du document doit être une chaîne de caractères.',
            'attendance_sheet.string' => 'Le chemin de la feuille de présence doit être une chaîne de caractères.',
            'agenda_items.array' => 'Les éléments de l\'ordre du jour doivent être un tableau.',
            'decisions.array' => 'Les décisions doivent être un tableau.',
            'participants_list.array' => 'La liste des participants doit être un tableau.',
            'follow_up_actions.array' => 'Les actions de suivi doivent être un tableau.',
            'tags.array' => 'Les tags doivent être un tableau.',
            'summary.string' => 'Le résumé doit être une chaîne de caractères.',
            'feedback_summary.string' => 'Le résumé des retours doit être une chaîne de caractères.',
            'satisfaction_rating.integer' => 'La note de satisfaction doit être un nombre entier.',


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
