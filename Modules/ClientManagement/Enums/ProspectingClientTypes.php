<?php

namespace Modules\ClientManagement\Enums;

class ProspectingClientTypes {

    const NEW_CLIENT = 'NEW_CLIENT';
    const OLD_CLIENT = 'OLD_CLIENT';

     public static function toArray()
    {
        return [
            self::NEW_CLIENT    => 'Nouveau Client',
            self::OLD_CLIENT => 'Ancien Client',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}