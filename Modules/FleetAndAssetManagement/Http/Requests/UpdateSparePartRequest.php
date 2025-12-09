<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Site;

class UpdateSparePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $hasSupplier = $this->has('supplier_uuid');

        if ($hasSupplier) {
            $supplier = Contact::where('uuid', $this->supplier_uuid)->first();
            $this->merge([
                'supplier_id' => $supplier->id ?? null,
            ]);
        }

        $hasSite = $this->has('site_uuid');

        if ($hasSite) {
            $site = Site::where('uuid', $this->site_uuid)->first();
            $this->merge([
                'site_id' => $site->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        $sparePart = $this->route('sparePart');
        $ignore_id = $sparePart ? $sparePart->id : null;
        return [
            'code' => 'nullable|unique:spare_parts,code,' . $ignore_id,
            'name' => 'nullable|unique:spare_parts,name,' . $ignore_id,
            'reference' => 'nullable|unique:spare_parts,reference,' . $ignore_id,
            'brand' => 'nullable',
            'unit' => 'nullable',
            'unit_price' => 'nullable',
            'stock_quantity' => 'nullable',
            'min_stock_alert' => 'nullable',
            'warehouse_location' => 'nullable',
            'supplier_id' => 'nullable|exists:contacts,id',
            'site_id' => 'nullable|exists:sites,id',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.exists' => 'Le fournisseur n\'existe pas',
            'site_id.exists' => 'Le site n\'existe pas',
            'code.unique' => 'Le code existe déjà',
            'name.unique' => 'Le nom existe déjà',
        ];
    }
}