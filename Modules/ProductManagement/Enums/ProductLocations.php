<?php

namespace Modules\ProductManagement\Enums;

class ProductLocations {

    const MIDOMBO = 'MIDOMBO';
    const ZONGO = 'ZONGO';
    const BLUE_INSTITUT = 'BLUE_INSTITUT';

     public static function toArray()
    {
        return [
            self::MIDOMBO    => 'MIDOMBO',
            self::ZONGO => 'ZONGO',
            self::BLUE_INSTITUT => 'BLUE INSTITUT',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}