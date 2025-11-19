<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Repositories\Contracts\WalletRepositoryInterface;

class WalletRepository implements WalletRepositoryInterface
{
    public function getAll()
    {
        return Wallet::all();
    }

    public function findByUuid($uuid): Wallet
    {
        $wallet = Wallet::where('uuid', $uuid)->first();
        if(!$wallet){
            throw new ModelNotFoundException('Wallet non trouvé');
        }
        return $wallet;
    }

    public function findById($id): Wallet
    {
        $wallet = Wallet::find();
        if(!$wallet){
            throw new ModelNotFoundException('Wallet non trouvé');
        }
        return $wallet;
    }

    public function create($data): Wallet
    {
        return Wallet::create($data);
    }

    public function update(Wallet $wallet, $data): bool
    {
        return $wallet->update($data);
    }

    public function delete(Wallet $wallet): bool
    {
        return $wallet->delete();
    }
}