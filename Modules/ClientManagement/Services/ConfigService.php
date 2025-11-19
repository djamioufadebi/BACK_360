<?php

namespace Modules\ClientManagement\Services;

use App\Exceptions\BusinessRuleException;
use Modules\ClientManagement\Entities\Config;
use Modules\ClientManagement\Repositories\Eloquent\ConfigRepository;
use Modules\ClientManagement\Repositories\Eloquent\WalletRepository;

class ConfigService
{
    public function __construct(
        protected ConfigRepository $config_repository, protected WalletRepository $wallet_repository
    ) {}

    public function getAllConfigs()
    {
        return $this->config_repository->getAll();
    }

    public function getConfigByUuid($uuid): Config
    {
        $config = $this->config_repository->findByUuid($uuid);
        return $config;
    }

    public function createConfig($data): Config
    {
        return $this->config_repository->create($data);
    }

    public function updateConfig(Config $config, $data): bool
    {
        return $this->config_repository->update($config, $data);
    }

    public function deleteConfig(Config $config): bool
    {
        return $this->config_repository->delete($config);
    }

    // Pour attacher un ou plusieurs wallets à une configuration
    public function syncWalletsToConfig(Config $config, $wallet_uuids): void
    {
        $wallet_ids = collect($wallet_uuids)->map(function ($uuid) {
            $wallet = $this->wallet_repository->findByUuid($uuid);
            if (!$wallet) {
                throw new BusinessRuleException("Un wallet n'existe pas.");
            }
            return $wallet->id;
        })->all();

        // Synchroniser les ids des wallets avec la configuration
        $config->wallets()->sync($wallet_ids);
    }
}
