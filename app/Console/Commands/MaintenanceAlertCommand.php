<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Modules\MailManagement\Entities\Contact;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Modules\FleetAndAssetManagement\Emails\MaintenanceAlertEmail;

class MaintenanceAlertCommand extends Command
{
    protected $signature = 'maintenance:alerts';
    protected $description = 'Envoyer des alertes de maintenance pour les équipements';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $today = Carbon::today();

        // Récupérer tous les plans de maintenance : // Alerte 7 jours avant
        $plans = MaintenancePlan::where('is_active', true)
            ->where('next_due_date', '<=', $today->addDays(7))
            ->get();

        foreach ($plans as $plan) {
            $this->sendAlert($plan);
        }
    }

    public function sendAlert(MaintenancePlan $plan)
    {
        // Récupérer l'équipement associé
        $equipment = $plan->equipment;

        // Envoi de l'alerte soit au manager du site actuelle de l'équipement, soit au driver de l'équipment quand driver_id n'est pas null
        $recipient = null;
        if ($equipment->driver_id) {
            $recipient = $equipment->driver?->email;
        } elseif ($equipment->current_site_id) {
            $currentSite = Site::where('id', $equipment->current_site_id)->first();
            if ($currentSite && $currentSite->manager_id) {
                $recipient = $currentSite->manager?->email ?? 'admin@example.com';
            }
        }

        if (empty($recipient)) {
            // on cherche maintenant les users qui ont le role "president ou admin"
            $users = User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['president', 'interim-president', 'admin']);
            })->get();
            if ($users->isNotEmpty()) {
                $recipient = $users->first()->email;
                $this->info('Aucun destinataire trouvé, envoi à un admin: ' . $recipient);
            } else {
                $recipient = 'admin@example.com';
                $this->info('Aucun admin trouvé, envoi à l\'admin par défaut: ' . $recipient);
            }
        }
        Mail::to($recipient)->send(new MaintenanceAlertEmail($equipment, $recipient));


        // Pour l'instant, on affiche une ligne de commande comme test
        $this->info('Alerte envoyée pour ' . $equipment->name);
    }
}
