<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductStoreStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stock' => [
                'required',
                'decimal:0,2',
                'min:0',
            ],
        ];
    }
}