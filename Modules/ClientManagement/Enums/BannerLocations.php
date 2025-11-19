<?php

namespace Modules\ClientManagement\Enums;

class BannerLocations {

    const SHOPPING = 'SHOPPING';
    const PANNEL_CLIENT = 'PANNEL_CLIENT';
    const HERO_SECTION = 'HERO_SECTION';

     public static function toArray()
    {
        return [
            self::SHOPPING    => 'PANIER',
            self::PANNEL_CLIENT => 'PANEL CLIENT',
            self::HERO_SECTION => 'HERO SECTION',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}