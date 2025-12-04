<?php

namespace Modules\MailManagement\Enums;

class MailStatus
{
    const INDEXED = 'indexed';
    const SUBMITTED = 'submitted';
    const ASSIGNED = 'assigned';
    const IN_PROGRESS = 'in_progress';
    const PENDING_VALIDATION = 'pending_validation';
    const COMPLETED = 'completed';
    const RETURNED = 'returned';
    const SENT = 'sent';
    const FINALISED = 'finalised';
    const DRAFT = 'draft';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::INDEXED    => 'Indexé',
            self::SUBMITTED    => 'Soumis',
            self::ASSIGNED => 'Affecté',
            self::IN_PROGRESS => 'En cours',
            self::SENT => 'Envoyé',
            self::PENDING_VALIDATION => 'En attente de validation',
            self::COMPLETED => 'Completé',
            self::RETURNED => 'Retourné',
            self::FINALISED => 'Finalisé',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}