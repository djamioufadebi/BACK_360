<?php

namespace Modules\Audit\Console;

use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;

class PruneActivityLogs extends Command
{
    protected $signature = 'audit:prune {--days=90}';
    protected $description = 'Supprime les logs d’activité plus vieux que N jours';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $count = Activity::where('created_at','<',now()->subDays($days))->delete();
        $this->info("Supprimé {$count} logs (> {$days} jours).");
        return self::SUCCESS;
    }
}
