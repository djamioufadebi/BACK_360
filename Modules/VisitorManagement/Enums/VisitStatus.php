<?php

namespace Modules\VisitorManagement\Enums;

enum VisitStatus: string
{
    const scheduled = 'scheduled';
    const checked_in = 'checked_in';
    const checked_out = 'checked_out';
    const cancelled = 'cancelled';

    public static function toArray()
    {
        return [
            self::scheduled => 'Programmé',
            self::checked_in => 'Entrée',
            self::checked_out => 'Sortie',
            self::cancelled => 'Annulé',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}