<?php

namespace Modules\FleetAndAssetManagement\Enums;

class MaintenanceJobStatus {
    const PLANNED = 'planned';
    const IN_PROGRESS = 'in_progress';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';

    public static function toArray()
    {
        return [
            self::PLANNED    => 'Programmé',
            self::IN_PROGRESS => 'En cours',
            self::COMPLETED => 'Terminé',
            self::CANCELLED => 'Annulé',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}