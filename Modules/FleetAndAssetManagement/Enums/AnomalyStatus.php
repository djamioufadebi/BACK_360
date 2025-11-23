<?php

namespace Modules\FleetAndAssetManagement\Enums;

class AnomalyStatus {
    const OPEN = 'open';
    const IN_PROGRESS = 'in_progress';
    const RESOLVED = 'resolved';
    const CLOSED = 'closed';

    public static function toArray()
    {
        return [
            self::OPEN    => 'OPEN',
            self::IN_PROGRESS => 'IN_PROGRESS',
            self::RESOLVED => 'RESOLVED',
            self::CLOSED => 'CLOSED',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}