<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\OperationCategory;

class CashBoxOperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    protected function prepareForValidation()
    {
        $operation_category_id = OperationCategory::where('uuid', $this->input('operation_category_id'))->value('id');

        if (!$operation_category_id) {
            throw new ModelNotFoundException("Catégorie d'opération non trouvée");
        }
       
        $this->merge([
            'operation_category_id' => $operation_category_id,
        ]);
    }

    public function rules(): array
    {
        return [
            'description' => 'required',
            'operation_date' => 'required',
            'amount' => 'required',
            'operation_category_id' => 'required|integer|exists:operation_categories,id',
            'payment_method' => 'required|string|max:60',
            'justify_document_path' => 'nullable|mimes:jpeg,jpg,png,pdf'
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'La description de l\'opération est obligatoire.',
            'operation_date.required' => 'La date de l\'opération est obligatoire.',

            'amount.required' => 'Le montant est obligatoire.',

            'operation_category_id.required' => 'La catégorie d\'opération est obligatoire.',
            'operation_category_id.exists' => 'La catégorie d\'opération sélectionnée n\'existe pas.',

            'payment_method.required' => 'La méthode de paiement est obligatoire.',

            'justify_document_path.mimes' => 'Le document doit être un fichier de type image (JPEG, JPG, PNG) ou PDF.',

        ];
    }
}
