<?php

namespace Modules\TaskManagement\Enums;

class TaskPriority
{
    public const LOW    = 'low';
    public const MEDIUM = 'medium';
    public const HIGH   = 'high';
    public const URGENT = 'urgent';

    /**
     * Libellés affichés (ex. pour l’UI).
     */
    public static function toArray(): array
    {
        return [
            self::LOW    => 'Faible',
            self::MEDIUM => 'Moyen',
            self::HIGH   => 'Élevé',
            self::URGENT => 'Urgent',
        ];
    }

    /**
     * Couleurs Tailwind associées (badge, pill, etc.).
     */
    public static function colors(): array
    {
        return [
            self::LOW    => 'bg-green-500',
            self::MEDIUM => 'bg-yellow-500',
            self::HIGH   => 'bg-red-500',
            self::URGENT => 'bg-red-800',
        ];
    }

    /**
     * Valeurs numériques (tri, pondération…).
     */
    public static function values(): array
    {
        return [
            self::LOW    => 1,
            self::MEDIUM => 2,
            self::HIGH   => 3,
            self::URGENT => 4,
        ];
    }

    /**
     * Liste des clés autorisées (utile en validation Rule::in()).
     */
    public static function keys(): array
    {
        return array_keys(self::toArray());
    }

    /**
     * Raccourcis d’accès sûrs (avec défauts raisonnables).
     */
    public static function getLabel(string $value): string
    {
        return self::toArray()[$value] ?? $value;
    }

    public static function getColor(string $value): string
    {
        return self::colors()[$value] ?? 'bg-gray-400';
    }

    public static function getValue(string $value): int
    {
        return self::values()[$value] ?? 0;
    }
}
