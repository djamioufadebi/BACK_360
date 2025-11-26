<?php

namespace Modules\FleetAndAssetManagement\Enums;

enum EveryUnit: string
{
    const KM = 'km';
    const HOURS = 'hours';
    const MONTHS = 'months';
    const YEARS = 'years';

    public static function toArray()
    {
        return [
            self::KM => 'Kilométrage',
            self::HOURS => 'Horaire',
            self::MONTHS => 'Mois',
            self::YEARS => 'An',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}