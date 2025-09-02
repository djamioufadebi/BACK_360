<?php

namespace Modules\VisitorManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatevisitRequest extends FormRequest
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