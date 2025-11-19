<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ClientManagement\Entities\Wallet;

class WalletMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'movement_date' => 'required',
            'description' => 'required', 'string', 'max:255',
            'amount' => 'required', 'numeric', 'min:0.01',
            'type' => 'required', 'string', Rule::in(['ENTRY', 'EXIT']),
            'payment_method' => 'required', 'string', 'max:60',
        ];
    }

    public function messages(): array
    {
        return [
            'movement_date.date'      => 'La date du mouvement doit être une date valide.',
            'description.required'    => 'La description est obligatoire.',
            'description.string'      => 'La description doit être une chaîne de caractères.',
            'description.max'         => 'La description ne doit pas dépasser 255 caractères.',
            'amount.required'         => 'Le montant du mouvement est obligatoire.',
            'amount.numeric'          => 'Le montant doit être un nombre.',
            'amount.min'              => 'Le montant doit être supérieur à zéro.',
            'type.required'           => 'Le type de mouvement est obligatoire.',
            'type.string'             => 'Le type de mouvement doit être une chaîne de caractères.',
            'type.in'                 => 'Le type de mouvement doit être soit ENTRÉE, soit SORTIE.',
            'payment_method.required' => 'Le mode de paiement est obligatoire.',
            'payment_method.string'   => 'Le mode de paiement doit être une chaîne de caractères.',
            'payment_method.max'      => 'Le mode de paiement ne doit pas dépasser 60 caractères.',
        ];
    }
}