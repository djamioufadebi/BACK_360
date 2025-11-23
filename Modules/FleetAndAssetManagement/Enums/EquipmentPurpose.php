<?php

namespace Modules\FleetAndAssetManagement\Enums;

enum EquipmentPurpose
{
    const Transfer = 'transfer';
    const Maintenance = 'maintenance';
    const Rental = 'rental';
    const Stock = 'stock';
    const Repair = 'repair';
    const Test = 'test';
    const Other = 'other';

    public static function toArray()
    {
        return [
            self::Transfer    => 'Transfert',
            self::Maintenance => 'Maintenance',
            self::Rental => 'Location',
            self::Stock => 'Stock',
            self::Repair => 'Réparation',
            self::Test => 'Test',
            self::Other => 'Autre',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}