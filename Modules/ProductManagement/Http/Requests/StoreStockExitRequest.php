<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\Product;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\ProductManagement\Entities\StockExitRequest;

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

        if ($this->filled('stock_exit_request_uuid')) {
            $stock_exit_request_id = StockExitRequest::where('uuid', $this->stock_exit_request_uuid)->value('id');
            $input['stock_exit_request_id'] = $stock_exit_request_id ?: null;
        }

         // 2. Conversion store_uuid → store_id
        if ($this->filled('store_uuid')) {
            $store_id = Store::where('uuid', $this->store_uuid)->value('id');
            $input['store_id'] = $store_id ?: null;
        }

        //3- destination_site_uuid - destination_site_id
        if ($this->filled('destination_site_uuid')) {
            $destination_site_id = Site::where('uuid', $this->destination_site_uuid)->value('id');
            $input['destination_site_id'] = $destination_site_id ?: null;
        }

        // 4. Conversion des items : product_uuid → product_id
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
            'store_id' => 'required|exists:stores,id',
            'destination_site_id' => 'nullable|exists:sites,id',
            'reason' => 'nullable|string|max:255',
            'project_code' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'observations' => 'nullable|string|max:255',
            'status' => 'nullable',
            'rejection_reason' => 'nullable|max:255',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.requested_quantity' => 'required|min:0',
            'items.*.comment' => 'nullable|max:255',
            'items.*.batch_number' => 'nullable|max:255',
            'items.*.expiry_date' => 'nullable|date',
            'stock_exit_request_id' => 'nullable|exists:stock_exit_requests,id',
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
            'store_id.required' => 'Le magasin est requis.',
            'store_id.exists' => 'Le magasin spécifié n\'existe pas.',
            'destination_site_id.exists' => 'Le site de destination spécifié n\'existe pas.',
            'stock_exit_request_id.exists' => 'La demande de sortie de stock spécifiée n\'existe pas.',
        ];
    }
}
