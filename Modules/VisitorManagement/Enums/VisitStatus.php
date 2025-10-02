<?php

namespace Modules\VisitorManagement\Enums;

enum VisitStatus: string
{
    case SCHEDULED = 'scheduled';
    case CHECKED_IN = 'checked_in';
    case CHECKED_OUT = 'checked_out';
    case CANCELLED = 'cancelled';

    public static function toArray()
    {
        return [
            self::SCHEDULED => 'Programmé',
            self::CHECKED_IN => 'Entrée',
            self::CHECKED_OUT => 'Sortie',
            self::CANCELLED => 'Annulé',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}