<?php

namespace Modules\TaskManagement\Enums;

class TaskStatus
{
    const ASSIGNED = 'assigned';
    const IN_PROGRESS = 'in_progress';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';
    const PENDING = 'pending';
    const BLOCKED = 'blocked';
    //en retard
    const OVERDUE = 'overdue';
    //en retard terminée
    const OVERDUE_COMPLETED = 'overdue_completed';

    public static function toArray()
    {
        return [
            self::ASSIGNED    => 'Affecté',
            self::IN_PROGRESS    => 'En cours',
            self::COMPLETED    => 'Completé',
            self::CANCELLED => 'Annulé',
            self::PENDING => 'En cours',
            self::BLOCKED => 'Bloqué',
            self::OVERDUE => 'En retard',
            self::OVERDUE_COMPLETED => 'En retard terminée',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}