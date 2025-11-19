<?php

namespace Modules\ClientManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\DB;
use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Entities\WalletMovement;
use Modules\ClientManagement\Repositories\Eloquent\WalletMovementRepository;

class WalletMovementService
{
    public function __construct(protected WalletMovementRepository $wallet_movement_repository) {}

    public function getWalletMovements(Wallet $wallet)
    {
        return $this->wallet_movement_repository->getByWallet($wallet);
    }

    public function findWalletMovementByUuid($uuid): WalletMovement
    {
        return $this->wallet_movement_repository->findByUuid($uuid);
    }

    public function createWalletMovement(Wallet $wallet, $data): WalletMovement
    {
        if ($data['amount'] <= 0) {
            throw new BusinessRuleException('Le montant doit être supérieur à 0.');
        }
        return DB::transaction(function () use ($wallet, $data) {
            $data['wallet_id'] = $wallet->id;
            $current_balance = $wallet->balance;

            // Calcul du solde après le mouvement
            if ($data['type'] === 'ENTRY') {
                $new_balance = $current_balance + $data['amount'];
            } else {
                $new_balance = $current_balance - $data['amount'];
            }

            // Mise à jour du solde du portefeuille
            $wallet->update(['balance' => $new_balance]);

            // Ajout du solde après le mouvement aux données
            $data['balance_after'] = $new_balance;

            return $this->wallet_movement_repository->create($data);
        });
    }


    public function deleteWalletMovement(Wallet $wallet, WalletMovement $wallet_movement): bool
    {
        return DB::transaction(function () use ($wallet, $wallet_movement) {

            $amount_difference = ($wallet_movement->type === 'ENTRY') ? -$wallet_movement->amount : $wallet_movement->amount;

            // On vérifie le solde avant la décrémentation
            if ($wallet->balance + $amount_difference < 0) {
                throw new BusinessRuleException('Impossible de supprimer ce mouvement car cela rendrait le solde négatif.');
            }

            // On inverse le mouvement sur le solde du portefeuille
            $wallet->increment('balance', $amount_difference);

            // On recalcule les soldes des mouvements après
            $subsequent_movements = $wallet_movement->wallet
                ->wallet_movements()
                ->where('movement_date', '>', $wallet_movement->movement_date)
                ->orderBy('movement_date', 'asc')
                ->get();

            foreach ($subsequent_movements as $subsequent_movement) {
                $subsequent_movement->update([
                    'balance_after' => $subsequent_movement->balance_after + $amount_difference
                ]);
            }

            return $this->wallet_movement_repository->delete($wallet_movement);
        });
    }
}
