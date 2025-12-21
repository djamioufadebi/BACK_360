<?php

namespace Modules\MailManagement\Enums;

class MailAssignmentPriority
{
    const normal = 'normal';
    const urgent = 'urgent';
    const important = 'important';
    const very_important = 'very_important';
    const urgent_important = 'urgent_important';

    public static function toArray()
    {
        return [
            self::normal    => 'Normale',
            self::urgent    => 'Urgent',
            self::important => 'Important',
            self::very_important => 'Très important',
            self::urgent_important => 'Urgent et important',
        ];
    }   

    public static function getLabel($value)
    {
        return self::toArray()[$value] ?? $value;
    }
}