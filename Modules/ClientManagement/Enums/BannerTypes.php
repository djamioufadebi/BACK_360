<?php

namespace Modules\ClientManagement\Enums;

class BannerTypes {

    const IMAGE = 'IMAGE';
    const SLIDER = 'SLIDER';
    const TEXT = 'TEXT';

     public static function toArray()
    {
        return [
            self::IMAGE    => 'IMAGE',
            self::SLIDER => 'SLIDE',
            self::TEXT => 'TEXTE',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}