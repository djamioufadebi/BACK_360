<?php

namespace Modules\FleetAndAssetManagement\Enums;
class MaintenanceType
{
    //'kilometric','hourly','calendar'
    const KILOMETRAGE = 'kilometric';
    const HORAIRE = 'hourly';
    const CALENDRIER = 'calendar';

    public static function toArray()
    {
        return [
            self::KILOMETRAGE => 'Kilométrage',
            self::HORAIRE => 'Horaire',
            self::CALENDRIER => 'Calendrier',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}
