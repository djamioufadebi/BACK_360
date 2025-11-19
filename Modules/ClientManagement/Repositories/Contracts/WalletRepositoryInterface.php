<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Modules\ClientManagement\Entities\Wallet;

interface WalletRepositoryInterface
{
    public function getAll();
    public function findByUuid($uuid): Wallet;
    public function findById($id): Wallet;
    public function create($data): Wallet;
    public function update(Wallet $wallet, $data): bool;
    public function delete(Wallet $wallet): bool;
}