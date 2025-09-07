<?php

namespace Modules\AdministrativeManagement\Constants;

use Modules\HRManagement\Entities\Group;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\ServiceNote;


final class EntityConstants
{
    public const ENTITIES = [
        'service_note' => [
            'model' => ServiceNote::class,
            'relation' => 'recipients',
            'notification_template' => 'emails.service_note_notification',
            'route_prefix' => '/service-notes',
        ],
        'event' => [
            'model' => Event::class,
            'relation' => 'participants',
            'notification_template' => 'emails.event_notification',
            'route_prefix' => '/events',
        ],
        'group' => [
            'model' => Group::class,
            'relation' => 'members',
            'notification_template' => 'emails.group_notification',
            'route_prefix' => '/groups',
        ],
        'announcement' => [
            'model' => Announces::class,
            'relation' => 'recipients',
            'notification_template' => 'emails.announcement_notification',
            'route_prefix' => '/announcements',
        ],
        'publication' => [
            'model' => Publication::class,
            'relation' => 'subscribers',
            'notification_template' => 'emails.publication_notification',
            'route_prefix' => '/publications',
        ],
    ];
}
