<?php

namespace Modules\FleetAndAssetManagement\Enums;
enum MaintenanceType: string {
    const KILOMETRAGE = 'kilometrage';
    const HORAIRE = 'horaire';
    const CALENDRIER = 'calendrier';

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
