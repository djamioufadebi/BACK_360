<?php

namespace Modules\MailManagement\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Emails\DeadlineReminderNotification;

class SendDeadlineReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public MailAssignment $assignment)
    {
    }

    public function handle(): void
    {
        // Re-vérifier l'état avant d'envoyer le mail.
        // Si le courrier a été traité entre-temps, on ne fait rien. C'est une sécurité cruciale.
        $assignment = $this->assignment->fresh();

        if ($assignment->status === 'completed') {
            return; // La tâche est annulée silencieusement.
        }

        // Envoyer la notification
        if ($assignment->assignedTo && $assignment->assignedTo->email) {
            Mail::to($assignment->assignedTo->email)
                ->queue(new DeadlineReminderNotification($assignment));
        }
    }
}
