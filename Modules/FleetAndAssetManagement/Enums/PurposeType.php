<?php

namespace Modules\FleetAndAssetManagement\Enums;

class PurposeType 
{
    const TRANSFER = 'transfer';
    const MAINTENANCE = 'maintenance';
    const RENTAL = 'rental';
    const STOCK = 'stock';
    const REPAIR = 'repair';
    const TEST = 'test';
    const OTHER = 'other';

    public static function toArray()
    {
        return [
            self::TRANSFER    => 'Transferé',
            self::MAINTENANCE => 'Maintenance',
            self::RENTAL => 'Location',
            self::STOCK => 'Stock',
            self::REPAIR => 'Réparation',
            self::TEST => 'Test',
            self::OTHER => 'Autre',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}
