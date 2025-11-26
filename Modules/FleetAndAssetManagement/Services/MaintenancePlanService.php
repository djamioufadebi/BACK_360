<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\MaintenancePlanRepository;

class MaintenancePlanService
{
    public function __construct(protected MaintenancePlanRepository $maintenance_plan_repository) {}

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->maintenance_plan_repository->all($request);
    }

    public function createMaintenancePlan(array $data): MaintenancePlan
    {
        return DB::transaction(function () use ($data) {
            return $this->maintenance_plan_repository->create($data);
        });
    }

    public function updateMaintenancePlan(MaintenancePlan $maintenance_plan, array $data): MaintenancePlan
    {
        return DB::transaction(function () use ($maintenance_plan, $data) {
            return $this->maintenance_plan_repository->update($maintenance_plan, $data);
        });
    }

    public function deleteMaintenancePlan(MaintenancePlan $maintenance_plan): bool
    {
        return $this->maintenance_plan_repository->delete($maintenance_plan);
    }

    public function findById(int $id): ?MaintenancePlan
    {
        return $this->maintenance_plan_repository->findById($id);
    }

    public function findByUuid(string $uuid): ?MaintenancePlan
    {
        return $this->maintenance_plan_repository->findByUuid($uuid);
    }

    //activateMaintenancePlan
    public function activateMaintenancePlan(MaintenancePlan $maintenance_plan): ?MaintenancePlan
    {
        $maintenance_plan->is_active = !$maintenance_plan->is_active;
        $maintenance_plan->save();
        return $maintenance_plan;
    }


    // Exemple de méthode pour calculer la date de la prochaine maintenance
    public function calculateNextMaintenance(MaintenancePlan $plan)
    {
        $next_due_date = null;
        switch ($plan->type) {
            case 'kilometric':
                $next_due_date = $this->calculateNextKilometricMaintenance($plan);
                break;
            case 'hourly':
                $next_due_date = $this->calculateNextHourlyMaintenance($plan);
                break;
            case 'calendar':
                $next_due_date = $this->calculateNextCalendarMaintenance($plan);
                break;
        }

        $plan->next_due_date = $next_due_date;
        $plan->save();
    }

    public function calculateNextKilometricMaintenance(MaintenancePlan $plan)
    {
        // Supposons que chaque maintenance soit tous les 10 000 km
        $current_km = $plan->equipment->odometer; 
        $next_due_km = $plan->next_due_km;

        // On calcule la prochaine date de maintenance basée sur les km
        return $current_km + $next_due_km;
    }

    

    public function calculateNextHourlyMaintenance(MaintenancePlan $plan)
    {
        // Logique pour calculer la prochaine maintenance horaire
        // si la maintenance est tous les 100 heures
        $current_hours = $plan->equipment->total_hours ?? 0;
        $next_due_hours = $plan->next_due_hours ?? 0;
        return $current_hours + $next_due_hours;
    }

    public function calculateNextCalendarMaintenance(MaintenancePlan $plan)
    {
        // si la maintenance est mensuelle
        $next_due_date = $plan->next_due_date;
        if ($next_due_date) {
            $next_due_date = Carbon::parse($next_due_date);
            // Ajouter un mois par défaut
            $next_due_date->addMonth();
        }
        return $next_due_date;
    }


    public function recalculateNextDue(MaintenancePlan $plan): void
    {
        if (!$plan->is_active) return;
        $equipment = $plan->equipment;
        if (!$equipment) return;

        $currentKm = $equipment->odometer_current ?? 0;
        $currentHours = $equipment->horameter_current ?? 0;
        $today = Carbon::today();

        match ($plan->type) {
            'kilometric' => $this->recalculateKilometric($plan, $currentKm),
            'hourly'     => $this->recalculateHourly($plan, $currentHours),
            'calendar'   => $this->recalculateCalendar($plan, $today),
        };

        $plan->save();
    }

    private function recalculateKilometric(MaintenancePlan $plan, int $currentKm): void
    {
        $interval = $plan->every_value; 

        if ($plan->last_done_km) {
            $nextKm = $plan->last_done_km + $interval;
        } else {
            // Première fois → on part du km actuel + intervalle
            $nextKm = $currentKm + $interval;
        }

        $plan->next_due_km = $nextKm;
        $plan->next_due_date = null;
        $plan->next_due_hours = null;
    }

    private function recalculateHourly(MaintenancePlan $plan, int $currentHours): void
    {
        $interval = $plan->every_value; 

        if ($plan->last_done_hours) {
            $nextHours = $plan->last_done_hours + $interval;
        } else {
            $nextHours = $currentHours + $interval;
        }

        $plan->next_due_hours = $nextHours;
        $plan->next_due_date = null;
        $plan->next_due_km = null;
    }

    private function recalculateCalendar(MaintenancePlan $plan, Carbon $today): void
    {
        $lastDate = $plan->last_done_date ? Carbon::parse($plan->last_done_date) : null;

        $nextDate = $lastDate?->copy() ?? $today->copy();

        if ($plan->every_unit === 'months') {
            $nextDate->addMonths($plan->every_value);
        } elseif ($plan->every_unit === 'years') {
            $nextDate->addYears($plan->every_value);
        }

        $plan->next_due_date = $nextDate;
        $plan->next_due_km = null;
        $plan->next_due_hours = null;
    }

    public function refreshAllPlansForEquipment($equipment): void
    {
        $equipment->maintenancePlans()->where('is_active', true)->each(function ($plan) {
            $this->recalculateNextDue($plan);
        });
    }
}
