<?php

namespace Modules\Audit\Enums;

class LogActions {

    const LOGIN = 'login';
    const LOGOUT = 'logout';
    const LOGIN_FAILED = 'login_failed';
    const CREATED = 'created';
    const UPDATED = 'updated';
    const DELETED = 'deleted';

     public static function toArray()
    {
        return [
            self::LOGIN    => 'Connexion',
            self::LOGOUT => 'Déconnexion',
            self::LOGIN_FAILED => 'Connexion echouée',
            self::CREATED => 'Création',
            self::UPDATED => 'Modification',
            self::DELETED => 'Suppression',
        ];
    }

    public static function getLabel($value): ?string
    {
        return self::toArray()[$value] ?? null;
    }
}