<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Modules\ClientManagement\Entities\Config;
use Modules\ClientManagement\Repositories\Contracts\ConfigRepoInterface;

class ConfigRepository implements ConfigRepoInterface
{
    public function getAll()
    {
        return Config::all();
    }

    public function findByUuid($uuid): Config
    {
        return Config::where('uuid', $uuid)->first();
    }

    public function findById($id): Config
    {
        return Config::find();
    }

    public function create($data): Config
    {
        return Config::create($data);
    }

    public function update(Config $config, $data): bool
    {
        return $config->update($data);
    }

    public function delete(Config $config): bool
    {
        return $config->delete();
    }
}