<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Entities\WalletMovement;

interface WalletMovementRepoInterface
{
    public function getByWallet(Wallet $wallet);
    public function findByUuid($uuid): WalletMovement;
    public function findById($id): WalletMovement;
    public function create($data): WalletMovement;
    public function delete(WalletMovement $wallet_movement): bool;
}