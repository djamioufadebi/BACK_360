<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exceptions\BusinessRuleException;
use Modules\ProductManagement\Entities\ProductStore;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\StockExitRequest;
use function App\Helpers\generateStockExitRequestReference;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Repositories\Eloquent\StockExitRequestRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;

class StockExitRequestService 
{
    public function __construct(protected StockExitRequestRepository $stock_exit_request_repository, protected ProductRepository $product_repository) {}

    public function getAllStockExitRequests(Request $request):AnonymousResourceCollection
    {
        return $this->stock_exit_request_repository->all($request);
    }


    public function getStockExitRequestByUuid(string $uuid): StockExitRequest
    {
        $stock_exit_request = $this->stock_exit_request_repository->findByUuid($uuid);
        if (! $stock_exit_request) {
            throw new ModelNotFoundException('Demande de sortie de stock non trouvée.');
        }

        return $stock_exit_request;
    }

    public function findByUuid(string $uuid): ?StockExitRequest
    {
        return $this->stock_exit_request_repository->findByUuid($uuid);
    }


    /**
     * Crée une nouvelle demande de sortie de stock.
     *
     * Règles :
     * - Si pas de stock_exit_request_id : c'est une demande initiée par l'employé, status = 'pending' par défaut
     * - Si stock_exit_request_id présent : c'est une validation par le magasinier, status = 'in-validation' par défaut
     * - Vérification stock uniquement quand stock_exit_request_id existe ET status = 'pending'
     *
     * @param array $data Données validées
     * @return StockExitRequest
     * @throws BusinessRuleException Si stock insuffisant
     */
    public function createStockExitRequest($data): StockExitRequest
    {
        return DB::transaction(function () use ($data) {

            // GÉNÉRATION AUTOMATIQUE DE LA RÉFÉRENCE
            $data['reference'] = generateStockExitRequestReference();

            // Déterminer le statut par défaut
            $isValidationByStore = !empty($data['stock_exit_request_id']) && $data['stock_exit_request_id'] !== null;
            if ($isValidationByStore === true) {
                $data['status'] = 'in-validation';
            } else {
                $data['status'] = 'pending';
            }

            //si stock_exit_request_id n'est pas null et le statut est pending, alors on vérifie si la quantité demandée est supérieure à la quantité en stock
            // Si c'est une mise à jour d'une demande existante en validation
            if (!empty($data['stock_exit_request_id']) && ($data['status'] ?? null) === 'in-validation') {
                $parentRequest = $this->stock_exit_request_repository->findById($data['stock_exit_request_id']);

                // Vérification du stock disponible pour chaque item
                foreach ($data['items'] ?? [] as $item) {
                    $productId = $item['product_id'];
                    $requestedQty = (float) ($item['requested_quantity'] ?? 0);

                    //mettre ajour le status de $parentRequest in-validation 
                    $parentRequest->update([
                        'status' => 'in-validation'
                    ]);

                    if ($requestedQty <= 0) {
                        // Ignorer les quantités nulles ou négatives
                        continue; 
                    }

                    // Récupérer le stock disponible dans le magasin concerné
                    $productStore = $this->getProductStore($productId, $parentRequest->store_id);

                    $product = $this->product_repository->findById($productId);

                    if ($productStore->stock < $requestedQty) {
                        throw new BusinessRuleException(
                            "La quantité demandée ({$requestedQty}) pour le produit :{$product->name}, référence {$product->reference} dépasse le stock disponible ({$productStore->stock}) dans le magasin." .
                            "Demandé : {$requestedQty} | Disponible : {$productStore->stock}"
                        );
                    }
                }
            }

            // Créer la demande d'abord
            $stock_exit_request = $this->stock_exit_request_repository->create($data);

            // Puis attacher les items via la relation
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $stock_exit_request->items()->create([
                        'product_id' => $item['product_id'],
                        'requested_quantity' => $item['requested_quantity'] ?? null,
                        'comment' => $item['comment'] ?? null,
                        'batch_number' => $item['batch_number'] ?? null,
                        'expiry_date' => $item['expiry_date'] ?? null,
                    ]);
                }
            }

            return $stock_exit_request;
        });
    }


    /**
     * Met à jour une demande de sortie de stock existante.
     *
     * Règles :
     * - Vérification stock si stock_exit_request_id existe ET statut devient ou reste 'pending'
     * - Gestion des items : update si existe (même product_id), create sinon
     *
     * @param StockExitRequest $stockExitRequest Instance existante
     * @param array $data Données à appliquer
     * @return StockExitRequest
     * @throws BusinessRuleException Si stock insuffisant
     */
    public function updateStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        return DB::transaction(function () use ($stock_exit_request, $data) {

            // 1. Mise à jour de la demande principale
            $updatedRequest = $this->stock_exit_request_repository->update($stock_exit_request, $data);

            // 2. Mise à jour de la référence si fournie
            $updatedRequest->reference = $data['reference'] ?? $updatedRequest->reference;

            // 3. Vérification stock si :
            //    - C'est une demande validée par le magasin (stock_exit_request_id existe)
            if ($updatedRequest->stock_exit_request_id !== null && $updatedRequest->status === 'pending') {
                foreach ($data['items'] ?? [] as $item) {
                    $productId = $item['product_id'];
                    $requestedQty = (float) ($item['requested_quantity'] ?? 0);

                    if ($requestedQty <= 0) {
                        continue;
                    }

                    $productStore = $this->getProductStore($productId, $updatedRequest->store_id);

                    if ($productStore->stock < $requestedQty) {
                        throw new BusinessRuleException(
                            "Stock insuffisant pour le produit ID {$productId}. " .
                            "Demandé : {$requestedQty} | Disponible : {$productStore->stock}"
                        );
                    }
                }
            }

            // 4. Gestion des items (update si existe, create sinon)
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $existingItem = $updatedRequest->items()
                        ->where('product_id', $item['product_id'])
                        ->first();

                    $itemData = [
                        'product_id'         => $item['product_id'],
                        'requested_quantity' => $item['requested_quantity'] ?? null,
                        'comment'            => $item['comment'] ?? null,
                        'batch_number'       => $item['batch_number'] ?? null,
                        'expiry_date'        => $item['expiry_date'] ?? null,
                    ];

                    if ($existingItem) {
                        $existingItem->update($itemData);
                    } else {
                        $updatedRequest->items()->create($itemData);
                    }
                }
            }

            return $updatedRequest->fresh(['items']);
        });
    }

    public function getProductStore($productId, $storeId)
    {
        //productId
       $product = $this->product_repository->findById($productId);
       
        $productStore = ProductStore::where([
            'product_id' => $productId,
            'store_id'   => $storeId,
        ])->first();

        if (!$productStore) {
            throw new BusinessRuleException(
                "Le produit : {$product->name} de référence : {$product->reference} n'existe pas dans le magasin associé à cette demande."
            );
        }
        
        return $productStore;
    }


    /**
     * Appelle le repository pour supprimer une étiquette
     *
     * @param  mixed $uuid
     * @return bool
     */
    public function deleteStockExitRequest(StockExitRequest $stock_exit_request): bool
    {
        return $this->stock_exit_request_repository->delete($stock_exit_request);
    }


    /**
     * Valider une demande de sortie de stock
     *
     * @param  StockExitRequest $stock_exit_request
     * @param  array $data
     * @return StockExitRequest
     */
    public function validateStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        $this->stock_exit_request_repository->validateStockExitRequest($stock_exit_request, $data);
        return $stock_exit_request;
    }

    
    /**
     * Rejeter une demande de sortie de stock
     *
     * @param  StockExitRequest $stock_exit_request
     * @param  array $data
     * @return StockExitRequest
     */
    public function rejectStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        $this->stock_exit_request_repository->rejectStockExitRequest($stock_exit_request, $data);
        return $stock_exit_request;
    }
    
    /**
     * Obtenir la liste des demandes en attentes
     *
     * @return AnonymousResourceCollection
     */
    public function getPendingStockExitRequests(Request $request): AnonymousResourceCollection
    {
        return $this->stock_exit_request_repository->getPendingStockExitRequests($request);
    }

    /**
     * Obtenir la liste des demandes en validation
     *
     * @return AnonymousResourceCollection
     */
    public function getInValidationStockExitRequests(Request $request): AnonymousResourceCollection
    {
        return $this->stock_exit_request_repository->getInValidationStockExitRequests($request);
    }



}