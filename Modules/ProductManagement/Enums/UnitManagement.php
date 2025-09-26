<?php

namespace Modules\ProductManagement\Enums;

class UnitManagement {

    const PIECE = 'PIECE';
    const LOT = 'LOT';
    const METTER = 'METTER';
    const cardboard = 'cardboard';

     public static function toArray()
    {
        return [
            self::PIECE    => 'Pièce',
            self::LOT    => 'Lot',
            self::METTER => 'Mètre',
            self::cardboard => 'Carton',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}