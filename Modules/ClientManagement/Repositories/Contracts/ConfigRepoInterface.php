<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Modules\ClientManagement\Entities\Config;

interface ConfigRepoInterface
{
    public function getAll();
    public function findByUuid($uuid): Config;
    public function findById($id): Config;
    public function create($data): Config;
    public function update(Config $config, $data): bool;
    public function delete(Config $config): bool;
}