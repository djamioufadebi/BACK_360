<?php

namespace Modules\MailManagement\Enums;

class MailItemConfidentiality
{
    const official = 'official';
    const confidential = 'confidential';

    public static function toArray()
    {
        return [
            self::official    => 'Officiel',
            self::confidential => 'Confidentiel',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}