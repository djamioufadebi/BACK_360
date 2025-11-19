<?php

namespace Modules\ClientManagement\Enums;

class TicketPriorities {

    const HIGH = 'HIGH';
    const MEDIUM = 'MEDIUM';
    const LOW = 'LOW';

     public static function toArray()
    {
        return [
            self::HIGH    => 'Elevé',
            self::MEDIUM => 'Moyen',
            self::LOW => 'Faible',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}