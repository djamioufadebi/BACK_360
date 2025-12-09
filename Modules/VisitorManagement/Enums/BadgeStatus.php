<?php

namespace Modules\VisitorManagement\Enums;

enum BadgeStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case EXPIRED = 'expired';
    case LOST     = 'lost';        
    case DAMAGED  = 'damaged';

    public static function toArray()
    {
        return [
            self::ACTIVE => 'Actif',
            self::INACTIVE => 'Inactif',
            self::EXPIRED => 'Expire',
            self::LOST => 'Perdu',
            self::DAMAGED => 'Endommagé',

        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}