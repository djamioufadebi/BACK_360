<?php

namespace Modules\FleetAndAssetManagement\Enums;

enum EquipmentEntryStatus: string
{
    const DRAFT = 'draft';
    const PENDING = 'pending';
    const APPROVED = 'approved';
    const REJECTED = 'rejected';
    const EXECUTED = 'executed';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PENDING => 'En attente',
            self::APPROVED => 'Approuvé',
            self::REJECTED => 'Rejeté',
            self::EXECUTED => 'Exécuté',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}