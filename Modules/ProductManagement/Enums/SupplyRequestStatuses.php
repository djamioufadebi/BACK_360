<?php

namespace Modules\ProductManagement\Enums;

class SupplyRequestStatuses {

    const PENDING = 'PENDING';
    const TREATED = 'TREATED';

     public static function toArray()
    {
        return [
            self::PENDING    => 'En cours',
            self::TREATED => 'Traité',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}