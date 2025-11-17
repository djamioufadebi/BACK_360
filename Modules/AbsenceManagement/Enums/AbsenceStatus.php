<?php

namespace Modules\AbsenceManagement\Enums;

class AbsenceStatus
{
    const DRAFT = 'draft';
    const PENDING = 'pending';
    const SUBMITTED = 'submitted';
    const APPROVED_MANAGER = 'approved_manager';
    const APPROVED_HR = 'approved_hr';
    const REJECTED = 'rejected';
    const CANCELED = 'canceled';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PENDING    => 'En attente',
            self::SUBMITTED    => 'Soumis',
            self::APPROVED_MANAGER => 'Approuvé par le manager',
            self::APPROVED_HR => 'Approuvé par le RH',
            self::REJECTED => 'Rejeté',
            self::CANCELED => 'Annulé',
        ];
    }

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}
