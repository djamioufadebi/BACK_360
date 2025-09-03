<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\AccessLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VisitorManagement\Transformers\AccessLogResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Repositories\Contracts\AccessLogInterface;

class AccessLogRepository implements AccessLogInterface
{
    public function create(array $data): AccessLog
    {
        return AccessLog::create($data);
    }

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = AccessLog::with(['visit', 'zone'])
            ->orderBy($request->input('sort', 'accessed_at'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('visit', function ($q) use ($request) {
                    $q->where('purpose', 'like', '%' . $request->search . '%');
                })->orWhereHas('zone', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            });
        }

        return AccessLogResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findByUuid(string $uuid): ?AccessLog
    {
        $access_log = AccessLog::with(['visit', 'zone'])->where('uuid', $uuid)->first();
        if (!$access_log) {
            throw new ModelNotFoundException(' Access log n\'est pas trouvé');
        }
        return $access_log;
    }

    public function findById(int $id): ?AccessLog
    {
        $access_log = AccessLog::with(['visit', 'zone'])->find($id);
        if (!$access_log) {
            throw new ModelNotFoundException(' Access log n\'est pas trouvé');
        }
        return $access_log;
    }

    public function update(AccessLog $access_log, array $data): AccessLog
    {
        $access_log->update($data);
        return $access_log;
    }

    public function delete(AccessLog $access_log): bool
    {
        return $access_log->delete();
    }

    public function disable(AccessLog $access_log): AccessLog
    {
        if ($access_log->is_disabled) {
            $this->update($access_log, [
                'is_disabled' => false,
                'status' => 'disabled'
            ]);
            
        } else {
            $this->update($access_log, [
                'is_disabled' => true,
                'status' => 'enabled'
            ]);
        }
        return $access_log;
    }


}