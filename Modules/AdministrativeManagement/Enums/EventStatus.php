<?php

namespace Modules\AdministrativeManagement\Enums;

class EventStatus
{
    const DRAFT = 'draft';
    const PUBLISHED = 'published';
    const CANCELLED = 'cancelled';

    public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PUBLISHED    => 'Publié',
            self::CANCELLED    => 'Annulé',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}