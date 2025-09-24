<?php

namespace Modules\MailManagement\Enums;

class MailStatus
{
    const indexed = 'indexed';
    const submitted = 'submitted';
    const assigned = 'assigned';
    const in_progress = 'in_progress';
    const completed = 'completed';
    const canceled = 'canceled';

    public static function toArray()
    {
        return [
            self::indexed    => 'Indexé',
            self::submitted    => 'Soumis',
            self::assigned => 'Affecté',
            self::in_progress => 'En cours',
            self::completed => 'Completé',
            self::canceled => 'Annulé',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}