<?php

namespace Modules\VisitorManagement\Enums;

enum BadgeStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case EXPIRED = 'expired';

    public static function toArray()
    {
        return [
            self::ACTIVE => 'Actif',
            self::INACTIVE => 'Inactif',
            self::EXPIRED => 'Expire',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}