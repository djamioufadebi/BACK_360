<?php

namespace Modules\ClientManagement\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Wallet;
use Modules\ClientManagement\Entities\WalletMovement;
use Modules\ClientManagement\Http\Requests\WalletMovementRequest;
use Modules\ClientManagement\Services\WalletMovementService;
use Modules\ClientManagement\Transformers\WalletMovementResource;

/**
 * @group Gestion des Mouvements d'un portefeuille  
 *
 * Ces points de terminaisons permettent de gérer les mouvements d'un portefeuille.
 */
class WalletMovementController extends Controller
{
    public function __construct(protected WalletMovementService $wallet_movement_service) {}

    /**
     * Obtenir les mouvement d'un portefeuille
     *
     * Ce point de terminaison permet d'accéder à la liste des mouvement d'un portefeuille.
     *
     * @authenticated
     */
    public function index(Wallet $wallet)
    {
        $wallet_movements = $this->wallet_movement_service->getWalletMovements($wallet);
        return successResponse('Liste des mouvements du portefeuille', WalletMovementResource::collection($wallet_movements));
    }


    public function store(Wallet $wallet, WalletMovementRequest $request)
    {
        $wallet_movement = $this->wallet_movement_service->createWalletMovement($wallet, $request->validated());
        return createdResponse('Mouvement de portefeuille créé avec succès', new WalletMovementResource($wallet_movement));
    }


    /**
     * Obtenir la suppression d'un portefeuille
     *
     * Ce point de terminaison permet de supprimer un portefeuille.
     *
     * @authenticated
     */
    public function destroy(Wallet $wallet, WalletMovement $wallet_movement)
    {
        $this->wallet_movement_service->deleteWalletMovement($wallet, $wallet_movement);
        return successResponse('Mouvement de portefeuille supprimé avec succès');
    }
}
