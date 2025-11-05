<?php

namespace Modules\Audit\Listeners;

use Illuminate\Events\Dispatcher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Spatie\Activitylog\Models\Activity;

use function activity;

class ModelActivitySubscriber
{
    public function subscribe(Dispatcher $events): void
    {
        $cfg = config('audit');

        if (($cfg['log_updated'] ?? true) === true) {
            $events->listen('eloquent.updated: *',  [self::class, 'onUpdated']);
        }
        if (($cfg['log_deleted'] ?? true) === true) {
            $events->listen('eloquent.deleted: *',      [self::class, 'onDeleted']);
        }
        if (($cfg['log_force_deleted'] ?? true) === true) {
            $events->listen('eloquent.forceDeleted: *', [self::class, 'onForceDeleted']);
        }
        if (($cfg['log_restored'] ?? true) === true) {
            $events->listen('eloquent.restored: *',     [self::class, 'onRestored']);
        }
        if (($cfg['log_created'] ?? false) === true) {
            $events->listen('eloquent.created: *',      [self::class, 'onCreated']);
        }
    }


    public function onUpdated(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (!$model instanceof Model || $this->shouldSkip($model)) return;

        // Attributs modifiés (ignore updated_at seul)
        $changes = $model->getChanges();
        unset($changes['updated_at']);
        if (empty($changes)) return;

        $before = Arr::only($model->getOriginal(), array_keys($changes));
        $after  = Arr::only($model->getAttributes(), array_keys($changes));

        $this->write('updated', $model, $before, $after);
    }

    public function onDeleted(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (!$model instanceof Model || $this->shouldSkip($model)) return;

        $before = $this->sanitize($model->getOriginal());
        $this->write('deleted', $model, $before, (object)[]);
    }

    public function onForceDeleted(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (!$model instanceof Model || $this->shouldSkip($model)) return;

        $before = $this->sanitize($model->getOriginal());
        $this->write('force_deleted', $model, $before, (object)[]);
    }

    public function onRestored(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (!$model instanceof Model || $this->shouldSkip($model)) return;

        $after = $this->sanitize($model->getAttributes());
        $this->write('restored', $model, (object)[], $after);
    }

    public function onCreated(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;
        if (!$model instanceof Model || $this->shouldSkip($model)) return;

        $after = $this->sanitize($model->getAttributes());
        $this->write('created', $model, (object)[], $after);
    }

    protected function write(string $event, Model $model, $before, $after): void
    {
        $logName = config('audit.log_name', 'models');

        activity($logName)
            ->when(auth()->check(), fn($a) => $a->causedBy(auth()->user()))
            ->performedOn($model)
            ->event($event)
            ->withProperties([
                'module'     => $this->moduleNameFrom($model),
                'model'      => get_class($model),
                'id'         => $model->getKey(),
                'before'     => $this->sanitize((array)$before),
                'after'      => $this->sanitize((array)$after),
                'ip'         => request()?->ip(),
                'user_agent' => request()?->userAgent(),
            ])
            ->log(class_basename($model) . ' ' . $event);
    }

    protected function shouldSkip(Model $model): bool
    {
        if ($model instanceof Activity) return true;

        foreach (config('audit.exclude_models', []) as $fqcn) {
            if ($model instanceof $fqcn) return true;
        }

        return (property_exists($model, 'disableActivityLog') && $model->disableActivityLog === true);
    }

    protected function sanitize(array $attrs): array
    {
        $hidden = config('audit.hidden_columns', [
            'password','remember_token','two_factor_secret','two_factor_recovery_codes',
            'client_secret','secret','token','access_token','refresh_token'
        ]);

        foreach ($hidden as $key) {
            if (array_key_exists($key, $attrs)) {
                $attrs[$key] = '[hidden]';
            }
        }
        return $attrs;
    }

    protected function moduleNameFrom(Model $model): string
    {
        $class = get_class($model);
        if (preg_match('/^Modules\\\\([^\\\\]+)/', $class, $m)) {
            return $m[1];
        }
        return 'App';
    }
}
