<?php

namespace Modules\InvoiceManagement\Enums;

class PaymentMethods {

    const ESPECES = 'ESPECES';
    const VIREMENT = 'VIREMENT';
    const CARTEBANCAIRE = 'CARTEBANCAIRE';
    const CHEQUES = 'CHEQUES';
    const MOBILEMONEY = 'MOBILEMONEY';
    const CREDIT = 'CREDIT';
    const AUTRE = 'AUTRE';

     public static function toArray()
    {
        return [
            self::ESPECES    => 'Espèces',
            self::VIREMENT    => 'Virement',
            self::CARTEBANCAIRE    => 'Carte bancaire',
            self::CHEQUES => 'Chèque',
            self::MOBILEMONEY => 'Mobile Money',
            self::CREDIT => 'Crédit',
            self::AUTRE => 'Autre',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}