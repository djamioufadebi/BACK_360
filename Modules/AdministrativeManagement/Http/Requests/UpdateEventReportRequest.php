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
            'created_by' => ['nullable', 'integer', 'exists:users,id'],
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
