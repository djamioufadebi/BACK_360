<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class StoreFuelRefillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $hasManager = $this->has('equipment_uuid');

        if ($hasManager) {
            $equipment = Equipment::where('uuid', $this->equipment_uuid)->first();
            $this->merge([
                'equipment_id' => $equipment->id ?? null,
            ]);
        }

        $hasSupplier = $this->has('supplier_uuid');

        if ($hasSupplier) {
            $supplier = Contact::where('uuid', $this->supplier_uuid)->first();
            $this->merge([
                'supplier_id' => $supplier->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => 'required|exists:equipments,id',
            'date' => 'nullable',
            'liters' => 'required|min:0.01',
            'price_per_liter' => 'nullable',
            'supplier' => 'nullable|exists:contacts,id'
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.required' => 'L\'équipement est obligatoire',
            'equipment_id.exists' => 'L\'équipement n\'existe pas',
            'date.required' => 'La date est obligatoire',
            'liters.required' => 'Le nombre de litres est obligatoire',
            'liters.min' => 'Le nombre de litres doit être supérieur à 0',
            'price_per_liter.required' => 'Le prix par litre est obligatoire',
            'supplier.required' => 'Le fournisseur est obligatoire',
            'supplier.exists' => 'Le fournisseur n\'existe pas',
        ];
    }
}