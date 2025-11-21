<?php

namespace Modules\FleetAndAssetManagement\Enums;

class SiteStatus {
    const ACTIVE = 'active';
    const INACTIVE = 'inactive';

    public static function toArray()
    {
        return [
            self::ACTIVE    => 'Actif',
            self::INACTIVE => 'Inactif',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}