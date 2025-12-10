<?php

namespace Modules\VisitorManagement\Enums;

enum BadgeStatus: string
{
    const ACTIVE = 'active';
    const INACTIVE = 'inactive';
    const EXPIRED = 'expired';
    const LOST     = 'lost';        
    const DAMAGED  = 'damaged';

    public static function toArray()
    {
        return [
            self::ACTIVE => 'Actif',
            self::INACTIVE => 'Inactif',
            self::EXPIRED => 'Expiré',
            self::LOST => 'Perdu',
            self::DAMAGED => 'Endommagé',

        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}