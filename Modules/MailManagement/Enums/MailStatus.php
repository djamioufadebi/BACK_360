<?php

namespace Modules\MailManagement\Enums;

class MailStatus
{
    const indexed = 'indexed';
    const submitted = 'submitted';
    const assigned = 'assigned';
    const in_progress = 'in_progress';
    const pending_validation = 'pending_validation';
    const completed = 'completed';
    const returned = 'returned';
    const sent = 'sent';
    const finalised = 'finalised';
    const draft = 'draft';

    public static function toArray()
    {
        return [
            self::draft    => 'Brouillon',
            self::indexed    => 'Indexé',
            self::submitted    => 'Soumis',
            self::assigned => 'Affecté',
            self::in_progress => 'En cours',
            self::sent => 'Envoyé',
            self::pending_validation => 'En attente de validation',
            self::completed => 'Completé',
            self::returned => 'Retourné',
            self::finalised => 'Finalisé',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}