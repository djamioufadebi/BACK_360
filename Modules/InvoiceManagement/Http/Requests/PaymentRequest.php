<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\InvoiceManagement\Entities\CashBox;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $cash_box_id = CashBox::where('uuid', $this->input('cash_box_uuid'))->value('id');
        if (!$cash_box_id) {
            throw new ModelNotFoundException("Caisse non trouvée");
        }
        $this->merge([
            'cash_box_id' => $cash_box_id,
        ]);
    }

    public function rules(): array
    {
        return [
            'amount_paid' => 'required|numeric|min:1',
            'payment_method' => 'required',
            'payment_date' => 'required',
            'reference' => 'nullable',
            'cash_box_id' => 'required|integer|exists:cash_boxes,id',
        ];
    }

    public function messages(): array
    {
        return [
            'amount_paid.required' => 'Le montant payé est obligatoire.',
            'amount_paid.numeric' => 'Le montant payé doit être un nombre.',
            'amount_paid.min' => 'Le montant payé doit être d\'au moins 1.',

            'payment_method.required' => 'La méthode de paiement est obligatoire.',

            'payment_date.required' => 'La date de paiement est obligatoire.',

            'cash_box_id.required' => 'La caisse est obligatoire.',
            'cash_box_id.integer' => 'L\'identifiant de la caisse doit être un nombre entier.',
            'cash_box_id.exists' => 'La caisse sélectionnée n\'existe pas.',
        ];
    }
}
