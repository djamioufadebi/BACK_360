<?php

namespace Modules\FleetAndAssetManagement\Enums;

class EquipmentStatus {

          //available', 'in_maintenance', 'reserved', 'out_of_service', 'rented', 'sold'
    const AVAILABLE = 'available';
    const IN_MAINTENANCE = 'in_maintenance';
    const RESERVED = 'reserved';
    const OUT_OF_SERVICE = 'out_of_service';
    const RENTED = 'rented';
    const SOLD = 'sold';
    

    public static function toArray()
    {
        return [
            self::AVAILABLE    => 'DISPONIBLE',
            self::RENTED => 'EN LOCATION',
            self::OUT_OF_SERVICE => 'EN SERVICE',
            self::IN_MAINTENANCE => 'EN MAINTENANCE',
            self::RESERVED => 'RESERVE',
            self::SOLD => 'VENDU',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}