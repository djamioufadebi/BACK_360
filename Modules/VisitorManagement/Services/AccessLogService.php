<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;

use Modules\VisitorManagement\Repositories\Eloquent\AccessLogRepository;
use Modules\VisitorManagement\Entities\AccessLog;

class AccessLogService 
{
    public function __construct(protected AccessLogRepository $access_log_repository)
    { }

    public function all(Request $request)
    {
        return $this->access_log_repository->all($request);
    }

    public function findById(int $id)
    {
        return $this->access_log_repository->findById($id);
    }

    public function findByUuid(string $uuid)
    {
        return $this->access_log_repository->findByUuid($uuid);
    }

    public function create(array $data)
    {
        return $this->access_log_repository->create($data);
    }

    public function update(AccessLog $access_log, array $data)
    {
        return $this->access_log_repository->update($access_log, $data);
    }

    public function delete(AccessLog $access_log)
    {
        return $this->access_log_repository->delete($access_log);
    }

    public function disable(AccessLog $access_log)
    {
        return $this->access_log_repository->disable($access_log);
    }
}