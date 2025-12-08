<?php

namespace Modules\VisitorManagement\Enums;

enum AccessLogType: string
{
    const entry = 'entry';
    const exit = 'exit';

    public static function toArray()
    {
        return [
            self::entry => 'Entrée',
            self::exit => 'Sortie',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}