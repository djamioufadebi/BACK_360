<?php

namespace Modules\ClientManagement\Services;

use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Repositories\Eloquent\WalletRepository;

class WalletService 
{
    public function __construct(protected WalletRepository $wallet_repository){ }

    public function getAllWallets()
    {
        return $this->wallet_repository->getAll();
    }

    public function getWalletByUuid($uuid): Wallet
    {
        return $this->wallet_repository->findByUuid($uuid);
    }

    public function createWallet($data): Wallet
    {
        $next_order_id = getNextModelID(Wallet::class);
        $data['num_account'] = generateRegistration('CCL', $next_order_id);

        return $this->wallet_repository->create($data);
    }

    public function updateWallet(Wallet $wallet, $data)
    {
        $wallet = $this->wallet_repository->update($wallet, $data);
        return $wallet;
    }

    public function deleteWallet(Wallet $wallet): bool
    {
        return $this->wallet_repository->delete($wallet);
    }
}