<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchMessagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'query' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages()
    {
        return [
            'query.required' => 'Le terme de recherche est requis.',
        ];
    }
}
