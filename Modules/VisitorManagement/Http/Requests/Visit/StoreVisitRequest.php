<?php

namespace Modules\VisitorManagement\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visitor_id' => 'required',
            'access_zone_id' => 'required',
        ];
    }
}