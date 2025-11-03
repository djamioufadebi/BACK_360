<?php

namespace Modules\AdministrativeManagement\Enums;

class EventType
{
    const meeting = 'meeting';
    const training = 'training';
    const audits = 'audits';
    const conference = 'conference';
    const party = 'party';
    const sensibilisation = 'sensibilisation';
    const others = 'others';

    public static function toArray()
    {
        return [
            self::meeting    => 'Réunion',
            self::training => 'Formation',
            self::audits => 'Audit Interne',
            self::conference => 'Conférence',
            self::party => 'Fête',
            self::sensibilisation => 'Sensibilisation',
            self::others => 'Autres',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}
