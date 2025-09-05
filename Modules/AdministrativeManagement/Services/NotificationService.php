<?php

namespace Modules\AdministrativeManagement\Services;

use Modules\AdministrativeManagement\Entities\ServiceNote;
use Modules\AdministrativeManagement\Notifications\ServiceNoteNotification;
use Illuminate\Notifications\Notification;

class NotificationService 
{
    /**
     * Send notification to employees about a service note
     *
     * @param ServiceNote $note The service note related to the notification
     * @param array $employees Array of employee models or IDs to notify
     * @param string $action The action that triggered the notification (e.g., 'added', 'updated')
     * @param string $type The type of notification (default: 'service_note')
     * @return void
     */
    public function sendNotification(ServiceNote $note, array $employees, string $action, string $type = 'service_note'): void
    {
        $notification = new ServiceNoteNotification($note, $action, $type);
        
        Notification::send($employees, $notification);
    }
}