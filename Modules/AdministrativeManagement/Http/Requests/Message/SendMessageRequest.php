<?php

namespace Modules\AdministrativeManagement\Http\Requests\Message;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string'],
            'attachments' => ['nullable'],
            'attachments.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Le contenu du message est requis.',
            'content.string' => 'Le contenu doit être une chaîne de caractères.',
            'discussion_id.required' => 'L\'identifiant de la discussion est requis.',
            'discussion_id.string' => 'L\'identifiant de la discussion doit être une chaîne de caractères.',

            'discussion_id.exists' => 'L\'identifiant de la discussion spécifié n\'existe pas.',
            'attachments.file' => 'Les pièces jointes doivent être des fichiers.',
            'attachments.array' => 'Les pièces jointes doivent être un tableau.',
            'attachments.*.file' => 'Les pièces jointes doivent être des fichiers.',
            'attachments.*.mimes' => 'Les pièces jointes doivent être des fichiers PDF, DOC, DOCX, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Les pièces jointes doivent être inférieures à 10 Mo.',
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
