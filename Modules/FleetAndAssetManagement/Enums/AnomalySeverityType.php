<?php

namespace Modules\FleetAndAssetManagement\Enums;

class AnomalySeverityType {
    const LOW = 'low';
    const MEDIUM = 'medium';
    const HIGH = 'high';
    const CRITICAL = 'critical';

    public static function toArray()
    {
        return [
            self::LOW    => 'Faible',
            self::MEDIUM => 'Moyen',
            self::HIGH => 'Elevé',
            self::CRITICAL => 'Critique',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}