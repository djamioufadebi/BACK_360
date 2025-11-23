<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnomalyRequest extends FormRequest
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