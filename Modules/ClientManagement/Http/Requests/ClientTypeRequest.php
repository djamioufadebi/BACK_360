<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'string',
                Rule::in(['PARTNER', 'STANDARD']),
            ],
            'partnership_agreement' => [
                'nullable',
                'file',
                'mimes:pdf',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de client est obligatoire.',
            'type.string' => 'Le type de client doit être une chaîne de caractères.',
            'type.in' => 'Le type de client sélectionné n\'est pas valide.',
            'partnership_agreement.file' => 'Le champ "partnership_agreement" doit être un fichier.',
            'partnership_agreement.mimes' => 'Le fichier de contrat de partenariat doit être au format PDF.',
        ];
    }
}
