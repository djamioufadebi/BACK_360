<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class UpdateFuelRefillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function prepareForValidation()
    {
        
        $hasEquipment = $this->has('equipment_uuid');

        if ($hasEquipment) {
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
            'liters' => 'required|min:0.01',
            'price_per_liter' => 'nullable',
            'supplier_id' => 'nullable|exists:contacts,id',
            'odometer_at_refill' => 'nullable',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10024',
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
            'supplier_id.required' => 'Le fournisseur est obligatoire',
            'supplier_id.exists' => 'Le fournisseur n\'existe pas',
            'receipt.required' => 'Le reçu est obligatoire',
            'receipt.mimes' => 'Le reçu doit être un fichier PDF, JPG, JPEG ou PNG',
            'receipt.max' => 'Le reçu doit être inférieur à 10 Mo',
        ];
    }
}