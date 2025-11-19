<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Entities\WalletMovement;
use Modules\ClientManagement\Repositories\Contracts\WalletMovementRepoInterface;

class WalletMovementRepository implements WalletMovementRepoInterface
{
    public function getByWallet(Wallet $wallet)
    {
        return WalletMovement::with('wallet', 'creator')->where('wallet_id', $wallet->id)->orderBy('created_at', 'desc')->get();
    }

    public function findByUuid($uuid): WalletMovement
    {
        $wallet_movement = WalletMovement::where('uuid', $uuid)->first();
        if (!$wallet_movement) {
            throw new ModelNotFoundException('Mouvement de portefeuille non trouvé');
        }
        return $wallet_movement;
    }

    public function findById($id): WalletMovement
    {
        $wallet_movement = WalletMovement::find();
        if (!$wallet_movement) {
            throw new ModelNotFoundException('Mouvement de portefeuille non trouvé');
        }
        return $wallet_movement;
    }

    public function create($data): WalletMovement
    {
        return WalletMovement::create($data);
    }

    public function delete(WalletMovement $wallet_movement): bool
    {
        return $wallet_movement->delete();
    }
}
