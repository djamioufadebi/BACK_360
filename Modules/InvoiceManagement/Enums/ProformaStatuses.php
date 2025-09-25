<?php

namespace Modules\InvoiceManagement\Enums;

class ProformaStatuses {

    const DRAFT = 'DRAFT';
    const VALIDATED = 'VALIDATED';
    const CANCELED = 'CANCELED';
    const INVOICED = 'INVOICED';

     public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::VALIDATED => 'Validé',
            self::CANCELED => 'Annulé',
            self::INVOICED => 'Facturé',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}