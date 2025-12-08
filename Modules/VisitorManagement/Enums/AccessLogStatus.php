<?php

namespace Modules\VisitorManagement\Enums;

enum AccessLogStatus: string
{
    const checked_in = 'checked_in';
    const checked_out = 'checked_out';

    public static function toArray()
    {
        return [
            self::checked_in => 'Entrée',
            self::checked_out => 'Sortie',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}