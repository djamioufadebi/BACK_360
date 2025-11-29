<?php

namespace Modules\FleetAndAssetManagement\Enums;

class EquipmentStatus {

    /**available', 'in_maintenance', 'reserved', 'out_of_service', 'rented', 'sold',
    transferred, lost, stolen, archived, in_use, in_transit*/
    const AVAILABLE = 'available';
    const IN_MAINTENANCE = 'in_maintenance';
    const RESERVED = 'reserved';
    const OUT_OF_SERVICE = 'out_of_service';
    const RENTED = 'rented';
    const SOLD = 'sold';
    const TRANSFERRED = 'transferred';
    const ASSIGN = 'assigned';
    const LOST = 'lost';
    const STOLEN = 'stolen';
    const ARCHIVED = 'archived';
    const IN_USE = 'in_use';
    const IN_TRANSIT = 'in_transit';

    public static function toArray()
    {
        return [
            self::AVAILABLE    => 'DISPONIBLE',
            self::RENTED => 'EN LOCATION',
            self::OUT_OF_SERVICE => 'EN SERVICE',
            self::IN_MAINTENANCE => 'EN MAINTENANCE',
            self::RESERVED => 'RESERVE',
            self::SOLD => 'VENDU',
            self::TRANSFERRED => 'TRANSFERT',
            self::ASSIGN => 'AFFECTE',
            self::LOST => 'PERDU',
            self::STOLEN => 'VOLÉ',
            self::ARCHIVED => 'ARCHIVÉ',
            self::IN_USE => 'EN UTILISATION',
            self::IN_TRANSIT => 'EN TRANSIT/MOUVEMENT',

        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}