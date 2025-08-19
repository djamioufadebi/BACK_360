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
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['string'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Le contenu du message est requis.',
            'content.string' => 'Le contenu doit être une chaîne de caractères.',
            'discussion_id.required' => 'L\'UUID de la discussion est requis.',
            'discussion_id.string' => 'L\'UUID de la discussion doit être une chaîne de caractères.',
            'discussion_id.exists' => 'L\'UUID de la discussion spécifiée n\'existe pas.',
            'attachments.array' => 'Les pièces jointes doivent être un tableau.',
            'attachments.*.string' => 'Les pièces jointes doivent être des chaînes de caractères.',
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
