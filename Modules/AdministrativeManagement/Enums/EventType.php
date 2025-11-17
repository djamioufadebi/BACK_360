<?php

namespace Modules\AdministrativeManagement\Enums;

class EventType
{
    const meeting = 'meeting';
    const training = 'training';
    const audits = 'audits';
    const conference_communication = 'conference_communication';
    const party = 'party';
    const sensibilisation = 'sensibilisation';
    const others = 'others';
    const general_assembly = 'general_assembly';

    public static function toArray()
    {
        return [
            self::meeting    => 'Réunion',
            self::training => 'Formation',
            self::audits => 'Audit Interne',
            self::conference_communication => 'Conférence/Communication',
            self::party => 'Fête',
            self::sensibilisation => 'Sensibilisation',
            self::others => 'Autres',
            self::general_assembly => 'Assemblée Générale',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}
