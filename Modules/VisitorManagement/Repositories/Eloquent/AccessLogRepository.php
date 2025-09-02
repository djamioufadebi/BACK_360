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
        return AccessLogResource::collection(AccessLog::all());
    }

    public function findByUuid(string $uuid): ?AccessLog
    {
        $access_log = AccessLog::where('uuid', $uuid)->first();
        if (!$access_log) {
            throw new ModelNotFoundException(' Access log n\'est pas trouvé');
        }
        return $access_log;
    }

    public function findById(int $id): ?AccessLog
    {
        $access_log = AccessLog::find($id);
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