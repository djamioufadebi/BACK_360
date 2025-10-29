<?php

namespace Modules\TaskManagement\Enums;

enum TaskStatus: string
{
    const ASSIGNED = 'assigned';
    const IN_PROGRESS = 'in_progress';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';
    const PENDING = 'pending';
    const BLOCKED = 'blocked';

    public static function toArray()
    {
        return [
            self::ASSIGNED    => 'Affecté',
            self::IN_PROGRESS    => 'En cours',
            self::COMPLETED    => 'Completé',
            self::CANCELLED => 'Annulé',
            self::PENDING => 'En attente',
            self::BLOCKED => 'Bloqué',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}