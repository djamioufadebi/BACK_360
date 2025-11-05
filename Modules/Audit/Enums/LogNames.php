<?php

namespace Modules\Audit\Enums;

class LogNames {

    const AUTH = 'auth';
    const MODELS = 'models';

     public static function toArray()
    {
        return [
            self::AUTH    => 'Authentification',
            self::MODELS => 'Ressource',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}