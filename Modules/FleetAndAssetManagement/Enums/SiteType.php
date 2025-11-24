<?php

namespace Modules\FleetAndAssetManagement\Enums;

enum SiteType
{
    const SITE = 'site';
    const WAREHOUSE = 'warehouse';
    const WORKSHOP = 'workshop';

    public static function toArray()
    {
        return [
            self::SITE    => 'Site',
            self::WAREHOUSE => 'Entrepôt',
            self::WORKSHOP => 'Atelier',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}