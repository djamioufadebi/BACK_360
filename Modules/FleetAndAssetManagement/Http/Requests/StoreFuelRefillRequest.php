<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\MailManagement\Entities\Contact;

class StoreFuelRefillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $equipment = $this->has('equipment_uuid');

        if ($equipment) {
            $equipment = Equipment::where('uuid', $this->equipment_uuid)->first();
            $this->merge([
                'equipment_id' => $equipment->id ?? null,
            ]);
        }

        $supplier = $this->has('supplier_uuid');

        if ($supplier) {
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
            // 'liters' => 'required|min:0.01',
            // 'price_per_liter' => 'nullable',
            // 'supplier_id' => 'nullable|exists:contacts,id',
            // 'odometer_at_refill' => 'nullable',
            // 'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10024',
            'quantity' => 'required|numeric|min:0.0001',
            'unit' => 'required|string|max:20',
            'fuel_type' => 'required|string|in:diesel,petrol,lpg,adblue,electric,other',
            'unit_price' => 'nullable|min:0',
            'total_cost' => 'nullable|min:0',
            'currency' => 'nullable|size:3',
            'payment_method' => 'nullable|string|in:cash,card,company_card,account,invoice,other',
            'supplier_id' => 'nullable|exists:contacts,id',
            'vendor_name' => 'nullable|string|max:191',
            'odometer_at_refill' => 'nullable|integer',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10024',
            'receipt_metadata' => 'nullable|array',
            'notes' => 'nullable|string',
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
            'receipt.required' => 'Le reçu est obligatoire',
            'receipt.mimes' => 'Le reçu doit être un fichier PDF, JPG, JPEG ou PNG',
            'receipt.max' => 'Le reçu doit être inférieur à 10 Mo',
        ];
    }
}
