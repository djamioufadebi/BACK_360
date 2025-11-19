<?php

namespace Modules\ClientManagement\Enums;

class TicketStatuses {

    const PENDING = 'PENDING';
    const IN_TREATMENT = 'IN_TREATMENT';
    const TREATED = 'TREATED';

     public static function toArray()
    {
        return [
            self::PENDING    => 'EN ATTENTE',
            self::IN_TREATMENT => 'EN TRAITEMENT',
            self::TREATED => 'TRAITE',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}