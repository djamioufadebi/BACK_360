<?php

namespace Modules\TaskManagement\Enums;

enum TaskPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case URGENT = 'urgent';

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'bg-green-500',
            self::MEDIUM => 'bg-yellow-500',
            self::HIGH => 'bg-red-500',
            self::URGENT => 'bg-red-800',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'faible',
            self::MEDIUM => 'moyen',
            self::HIGH => 'élevé',
            self::URGENT => 'urgent',
        };
    }

    //attribuer un chiffre a chaque priorite
    public function value(): int
    {
        return match ($this) {
            self::LOW => 1,
            self::MEDIUM => 2,
            self::HIGH => 3,
            self::URGENT => 4,
        };
    }

    //get color
    public static function getColor($value)
    {
        if ($value instanceof self) {
            return $value->color();
        }

        $enum = self::tryFrom((string) $value);
        return $enum?->color() ?? (string) $value;
    }

    //get value
    public static function getValue($value)
    {
        if ($value instanceof self) {
            return $value->value();
        }

        $enum = self::tryFrom((string) $value);
        return $enum?->value() ?? (string) $value;
    }

    public static function getLabel($value)
    {
        if ($value instanceof self) {
            return $value->label();
        }

        $enum = self::tryFrom((string) $value);
        return $enum?->label() ?? (string) $value;
    }
}
