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
        $key  = 'dash:general:u'.$user->id;

        return Cache::remember($key, $ttl, function () use ($user) {
            $data = [
                'meta' => [
                    'user_id'      => $user->id,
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

    public function getDashboardStatsTaskManagement(User $user): array
    {
        return $this->runSingle('tasks', $user, [
            // Valeurs par défaut si provider absent
            'total_tasks' => 0,
            'completed_tasks' => 0,
            'pending_tasks' => 0,
            'overdue_tasks' => 0,
            'latest_tasks' => [],
        ]);
    }

    public function getDashboardStatsProjectManagement(User $user): array
    {
        return $this->runSingle('projects', $user, [
            'total_projects' => 0,
            'completed_projects' => 0,
            'pending_projects' => 0,
            'overdue_projects' => 0,
            'latest_projects' => [],
        ]);
    }

    public function getDashboardStatsMailManagement(User $user): array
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

    public function getDashboardStatsProductManagement(User $user): array
    {
        return $this->runSingle('products', $user, [
            'total_products' => 0,
            'completed_products' => 0,
            'pending_products' => 0,
            'overdue_products' => 0,
            'latest_products' => [],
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