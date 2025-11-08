<?php

namespace Modules\MailManagement\Enums;

class MailItemType
{
    const incoming = 'incoming';
    const outgoing = 'outgoing';

    public static function toArray()
    {
        return [
            self::incoming    => 'Arrivé',
            self::outgoing => 'Départ',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}