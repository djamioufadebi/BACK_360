<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Database\Eloquent\Model;
use Modules\VisitorManagement\Entities\VisitHistoryLog;

class VisitHistoryLogService 
{
    public function logAction(Model $entity, string $action, array $details, string $description): void
    {
        VisitHistoryLog::create([
            'loggable_id' => $entity->id,
            'loggable_type' => get_class($entity),
            'action' => $action,
            'details' => $details,
            'performed_by' => auth()->id(),
            'description' => $description,
        ]);
    }
}