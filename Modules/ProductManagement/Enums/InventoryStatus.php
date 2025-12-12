<?php

namespace Modules\ProductManagement\Enums;

enum InventoryStatus: string
{
    const DRAFT = 'draft';
    const IN_PROGRESS = 'in_progress';
    const COMPLETED = 'completed';
    const VALIDATED = 'validated';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::IN_PROGRESS => 'En cours',
            self::COMPLETED => 'Terminé',
            self::VALIDATED => 'Validé',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}