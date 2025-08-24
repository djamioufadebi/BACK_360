<?php

namespace Modules\HRManagement\Enums;

class MaritalStatuses {

    const SINGLE = 'SINGLE';
    const MARRIED = 'MARRIED';
    const DIVORCED = 'DIVORCED';
    const WIDOWEB = 'WIDOWEB';

     public static function toArray()
    {
        return [
            self::SINGLE    => 'Célibataire',
            self::MARRIED => 'Marié(e)',
            self::DIVORCED => 'Divorcé(e)',
            self::WIDOWEB => 'Veuf(e)',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}