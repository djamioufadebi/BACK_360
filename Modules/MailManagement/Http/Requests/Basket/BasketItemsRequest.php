<?php

namespace Modules\MailManagement\Http\Requests\Basket;

use Illuminate\Foundation\Http\FormRequest;

class BasketItemsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'per_page' => ['nullable','integer','min:1','max:200'],
        ];
    }
}
