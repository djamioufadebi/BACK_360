<?php

namespace Modules\DashboardManagement\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;
use Illuminate\Container\Container;

class DashboardService 
{
   /** @var DashboardStatsProviderInterface[] */
    protected array $providers = [];

    public function __construct(protected Container $app)
    {
        foreach (config('dashboard.providers', []) as $cls) {
            if (class_exists($cls)) {
                $inst = $this->app->make($cls);
                if ($inst instanceof DashboardStatsProviderInterface) {
                    $this->providers[] = $inst;
                }
            }
        }
    }

    /** Dashboard général : agrège tous les providers activés. */
    public function getDashboardStats(User $user): array
    {
        $ttl  = (int) config('dashboard.cache_ttl', 60);
        $key  = 'dash:general:u'.$user->uuid;

        return Cache::remember($key, $ttl, function () use ($user) {
            $data = [
                'meta' => [
                    'user_uuid'      => $user->uuid,
                    'generated_at' => now()->toIso8601String(),
                    'modules'      => [],
                ],
                'data' => [],
            ];

            foreach ($this->providers as $p) {
                if (!$p->supports($user)) continue;
                $k = $p->key();
                $data['meta']['modules'][] = $k;
                $data['data'][$k] = $p->stats($user);
            }
            return $data;
        });
    }

    // --- Méthodes simples par module (compatibles avec tes routes) ---

    public function getDashboardStatsTask(User $user): array
    {
        return $this->runSingle('tasks', $user, [
            'total_tasks' => 0,
            'completed_tasks' => 0,
            'pending_tasks' => 0,
            'overdue_tasks' => 0,
            'latest_tasks' => [],
        ]);
    }

    public function getDashboardStatsProject(User $user): array
    {
        return $this->runSingle('projects', $user, [
            'total_projects' => 0,
            'completed_projects' => 0,
            'pending_projects' => 0,
            'overdue_projects' => 0,
            'latest_projects' => [],
        ]);
    }

    public function getDashboardStatsMail(User $user): array
    {
        return $this->runSingle('mails', $user, [
            'total_mails' => 0,
            'affected_mails' => 0,
            'in_progress_mails' => 0,
            'completed_mails' => 0,
            'pending_mails' => 0,
            'overdue_mails' => 0,
            'latest_mails' => [],
        ]);
    }

    public function getDashboardStatsProduct(User $user): array
    {
        return $this->runSingle('products', $user, [
            'total_products' => 0,
            'completed_products' => 0,
            'pending_products' => 0,
            'overdue_products' => 0,
            'latest_products' => [],
        ]);
    }

    public function getDashboardStatsInvoice(User $user): array
    {
        return $this->runSingle('invoices', $user, [
            'total_invoices' => 0,
            'completed_invoices' => 0,
            'pending_invoices' => 0,
            'overdue_invoices' => 0,
            'latest_invoices' => [],
        ]);
    }

    public function getDashboardStatsClient(User $user): array
    {
        return $this->runSingle('clients', $user, [
            'total_clients' => 0,
            'completed_clients' => 0,
            'pending_clients' => 0,
            'overdue_clients' => 0,
            'latest_clients' => [],
        ]);
    }

    public function getDashboardStatsFleet(User $user): array
    {
        return $this->runSingle('fleet', $user, [
            'total_fleet' => 0,
            'completed_fleet' => 0,
            'pending_fleet' => 0,
            'overdue_fleet' => 0,
            'latest_fleet' => [],
        ]);
    }

    public function getDashboardStatsAnnounce(User $user): array
    {
        return $this->runSingle('announces', $user, [
            'total_announces' => 0,
            'completed_announces' => 0,
            'pending_announces' => 0,
            'overdue_announces' => 0,
            'latest_announces' => [],
        ]);
    }

    public function getDashboardStatsAbsence(User $user): array
    {
        return $this->runSingle('absences', $user, [
            'total_absences' => 0,
            'completed_absences' => 0,
            'pending_absences' => 0,
            'overdue_absences' => 0,
            'latest_absences' => [],
        ]);
    }

    // --- Helpers ---

    protected function runSingle(string $key, User $user, array $fallback): array
    {
        $ttl  = (int) config('dashboard.cache_ttl', 60);
        $ckey = "dash:single:$key:u".$user->id;

        return Cache::remember($ckey, $ttl, function () use ($key, $user, $fallback) {
            $provider = collect($this->providers)->first(fn($p) => $p->key() === $key && $p->supports($user));
            return $provider ? $provider->stats($user) : $fallback;
        });
    }

}