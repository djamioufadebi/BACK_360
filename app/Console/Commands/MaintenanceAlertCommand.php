<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Notifications\MaintenanceDueNotification;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;

class MaintenanceAlertCommand extends Command
{
    protected $signature = 'maintenance:alerts';
    protected $description = 'Envoie des alertes de maintenance (7j, 3j, 1j avant + dépassement)';

    public function handle()
    {
        $today = Carbon::today();
        $plans = MaintenancePlan::with(['equipment.driver', 'equipment.site.manager'])
            ->where('is_active', true)
            ->get();

        foreach ($plans as $plan) {
            $this->checkAndSendAlerts($plan, $today);
        }

        $this->info('Alertes de maintenance envoyées avec succès !');
    }

    private function checkAndSendAlerts(MaintenancePlan $plan, Carbon $today)
    {
        $equipment = $plan->equipment;
        $recipients = $this->getRecipients($equipment);

        $triggered = false;
        $message = '';

        match ($plan->type) {
            'kilometric' => $triggered = $this->checkKilometric($plan, $equipment, $message),
            'hourly'     => $triggered = $this->checkHourly($plan, $equipment, $message),
            'calendar'   => $triggered = $this->checkCalendar($plan, $today, $message),
        };

        if ($triggered && $recipients->isNotEmpty()) {
            $equipment->notify(new MaintenanceDueNotification($plan, $message));
            foreach ($recipients as $user) {
                $user->notify(new MaintenanceDueNotification($plan, $message));
            }
        }
    }

    private function checkKilometric(MaintenancePlan $plan, $equipment, &$message): bool
    {
        $current = $equipment->odometer_current ?? 0;
        $due = $plan->next_due_km;

        if ($current >= $due + 1000) {
            $message = "DÉPASSEMENT : +" . ($current - $due) . " km";
            return true;
        }
        if ($current >= $due - 500 && $current < $due) {
            $message = "ALERTE : dans " . ($due - $current) . " km";
            return true;
        }
        return false;
    }

    private function checkHourly(MaintenancePlan $plan, $equipment, &$message): bool
    {
        $current = $equipment->horameter_current ?? 0;
        $due = $plan->next_due_hours;

        if ($current >= $due + 50) {
            $message = "DÉPASSEMENT : +" . ($current - $due) . " heures";
            return true;
        }
        if ($current >= $due - 25 && $current < $due) {
            $message = "ALERTE : dans " . ($due - $current) . " heures";
            return true;
        }
        return false;
    }

    private function checkCalendar(MaintenancePlan $plan, Carbon $today, &$message): bool
    {
        $due = Carbon::parse($plan->next_due_date);

        if ($today->greaterThan($due)) {
            $message = "DÉPASSEMENT : depuis le " . $due->format('d/m/Y');
            return true;
        }

        $days = [7, 3, 1];
        foreach ($days as $day) {
            if ($today->equalTo($due->copy()->subDays($day))) {
                $message = "ALERTE : dans $day jour" . ($day > 1 ? 's' : '');
                return true;
            }
        }
        return false;
    }

    private function getRecipients($equipment)
    {
        $users = collect();

        // 1. Conducteur actuel
        if ($equipment->driver) {
            $users->push($equipment->driver->user);
        }

        // 2. Manager du site actuel
        if ($equipment->site?->manager) {
            $users->push($equipment->site->manager->user);
        }

        // 3. Admin / Président (toujours notifié en cas critique)
        if ($equipment->status === 'out_of_service' || $this->isOverdue($equipment)) {
            $users = $users->merge(
                \App\Models\User::role(['admin', 'president', 'interim-president'])->get()
            );
        }

        return $users->filter()->unique('id');
    }
}