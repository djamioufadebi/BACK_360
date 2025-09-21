<?php

namespace Modules\MailManagement\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\MailManagement\Entities\MailAssignment;

class CheckMailDeadlinesCommand extends Command
{
    protected $signature = 'mail:check-deadlines';
    protected $description = 'Vérifie les délais des courriers et envoie des rappels.';

    public function handle()
    {
        $now = now();
        $this->info('Vérification des délais des courriers...');

        // Cas 1 : Courriers en retard
        $overdueAssignments = MailAssignment::where('deadline', '<', $now)
            ->where('status', '!=', 'completed')
            ->get();

        foreach ($overdueAssignments as $assignment) {
            // TODO: Envoyer une notification "En retard" à l'agent et/ou son manager
            // Mail::to($assignment->assignedTo->email)->queue(new OverdueMailNotification($assignment));
            $this->warn("Le courrier '{$assignment->mailItem->subject}' est en retard.");
        }

        // Cas 2 : Courriers arrivant à échéance demain
        $reminders = MailAssignment::whereBetween('deadline', [$now, $now->copy()->addDay()])
            ->where('status', '!=', 'completed')
            ->get();

        foreach ($reminders as $assignment) {
            // TODO: Envoyer une notification "Rappel" à l'agent
            // Mail::to($assignment->assignedTo->email)->queue(new DeadlineReminderNotification($assignment));
            $this->info("Rappel pour le courrier '{$assignment->mailItem->subject}'.");
        }

        $this->info('Vérification terminée.');
        return 0;
    }
}
