<?php
namespace Modules\AbsenceManagement\Enums;

class AbsenceStatus
{
    const DRAFT = 'draft';
    const PENDING = 'pending';
    const APPROVED_MANAGER = 'approved_manager';
    const APPROVED_HR = 'approved_hr';
    const REJECTED = 'rejected';
    const CANCELED = 'canceled';

     public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PENDING    => 'Soumise',
            self::APPROVED_MANAGER => 'Approuvée par le manager',
            self::APPROVED_HR => 'Approuvée par le RH',
            self::REJECTED => 'Rejetée',
            self::CANCELED => 'Annulée',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}