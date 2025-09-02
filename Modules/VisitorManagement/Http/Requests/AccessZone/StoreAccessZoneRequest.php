<?php

namespace Modules\VisitorManagement\Http\Requests\AccessZone;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccessZoneRequest extends FormRequest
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