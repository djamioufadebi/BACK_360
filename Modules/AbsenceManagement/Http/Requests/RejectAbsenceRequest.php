<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required','string','min:3']
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Le motif de rejet est requis.',
            'reason.string'   => 'Le motif de rejet doit être une chaîne de caractères.',
            'reason.min'      => 'Le motif de rejet doit contenir au moins 3 caractères.',
        ];
    }
}