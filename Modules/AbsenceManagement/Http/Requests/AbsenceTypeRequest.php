<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbsenceTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Ajoute tes règles ici
        ];
    }
}