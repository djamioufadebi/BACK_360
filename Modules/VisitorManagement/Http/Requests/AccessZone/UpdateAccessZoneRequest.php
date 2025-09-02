<?php

namespace Modules\VisitorManagement\Http\Requests\AccessZone;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccessZoneRequest extends FormRequest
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