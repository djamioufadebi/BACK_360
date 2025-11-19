<?php

namespace Modules\ClientManagement\Enums;

class ContentStatuses {

    const DRAFT = 'DRAFT';
    const PUBLISHED = 'PUBLISHED';
    const ARCHIVED = 'ARCHIVED';

     public static function toArray()
    {
        return [
            self::DRAFT    => 'Brouillon',
            self::PUBLISHED => 'Publié',
            self::ARCHIVED => 'Archivé',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}