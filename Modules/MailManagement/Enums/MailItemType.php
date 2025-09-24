<?php

namespace Modules\MailManagement\Enums;

class MailItemType
{
    const incoming = 'incoming';
    const outgoing = 'outgoing';

    public static function toArray()
    {
        return [
            self::incoming    => 'Entrant',
            self::outgoing => 'Sortant',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}