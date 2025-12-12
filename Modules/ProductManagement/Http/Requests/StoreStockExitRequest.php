<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Product;

class StoreStockExitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $input = [];

        // 1. Conversion beneficiary_uuid → beneficiary_id
        if ($this->filled('beneficiary_uuid')) {
            $beneficiary_id = Employee::where('uuid', $this->beneficiary_uuid)->value('id');
            $input['beneficiary_id'] = $beneficiary_id ?: null;
        }

        // 2. Conversion des items : product_uuid → product_id
        if ($this->has('items') && is_array($this->items)) {
            $normalizedItems = [];

            foreach ($this->items as $item) {
                $product_id = null;

                if (! empty($item['product_uuid'])) {
                    $product_id = Product::where('uuid', $item['product_uuid'])->value('id');
                } elseif (! empty($item['product_id'])) {
                    $product_id = $item['product_id'];
                }

                $normalizedItems[] = [
                    'product_id' => $product_id,
                    'requested_quantity' => $item['requested_quantity'] ?? null,
                    'comment' => $item['comment'] ?? null,
                    'batch_number' => $item['batch_number'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                ];
            }

            $input['items'] = $normalizedItems;
        }

        // ON MERGE TOUT EN UNE FOIS → PROPRE ET SÛR
        $this->merge($input);
    }

    public function rules(): array
    {
        return [
            'beneficiary_id' => 'required|exists:employees,id',
            'beneficiary_name' => 'nullable|string|max:255',
            'reason' => 'required|string|max:255',
            'project_code' => 'nullable|string|max:255',
            'destination' => 'required|string|max:255',
            'status' => 'nullable',
            'rejection_reason' => 'nullable|max:255',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.requested_quantity' => 'required|min:0',
            'items.*.comment' => 'nullable|max:255',
            'items.*.batch_number' => 'nullable|max:255',
            'items.*.expiry_date' => 'nullable|date',

        ];
    }

    public function messages()
    {
        return [
            'beneficiary_id.required' => 'Le bénéficiaire est requis.',
            'items.*.product_id.required' => 'Le produit est requis.',
            'items.*.requested_quantity.required' => 'La quantité est requise.',
            'items.*.product_id.exists' => 'Le produit spécifié n\'existe pas.',
            'beneficiary_id.exists' => 'Le bénéficiaire spécifié n\'existe pas.',
        ];
    }
}
