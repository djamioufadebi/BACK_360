<?php

namespace Modules\ProductManagement\Enums;

enum StockExitRequestStatus: string
{
    const DRAFT = 'draft';
    const PENDING = 'pending';
    const APPROVED = 'approved';
    const REJECTED = 'rejected';
    const EXECUTED = 'executed';
    const IN_VALIDATION = 'in-validation';
    //valider la demande de sortie
    const VALIDATED = 'validated';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PENDING => 'En attente',
            self::APPROVED => 'Approuvée',
            self::REJECTED => 'Rejetée',
            self::EXECUTED => 'Exécutée',
            self::IN_VALIDATION => 'En attente de validation',
            self::VALIDATED => 'Validée',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}