<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\StockExitRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Repositories\Eloquent\StockExitRequestRepository;
use function App\Helpers\generateStockExitRequestReference;

class StockExitRequestService 
{
    public function __construct(protected StockExitRequestRepository $stock_exit_request_repository) {}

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


    public function createStockExitRequest($data): StockExitRequest
    {
        return DB::transaction(function () use ($data) {

            // GÉNÉRATION AUTOMATIQUE DE LA RÉFÉRENCE
        $data['reference'] = generateStockExitRequestReference();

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

    public function findByUuid(string $uuid): ?StockExitRequest
    {
        return $this->stock_exit_request_repository->findByUuid($uuid);
    }


    public function updateStockExitRequest(StockExitRequest $stock_exit_request, $data): StockExitRequest
    {
        return DB::transaction(function () use ($stock_exit_request, $data) {
            
            $stockexitrequest = $this->stock_exit_request_repository->update($stock_exit_request, $data);

                        // Mettre à jour la référence
            $stockexitrequest->reference = $data['reference'] ?? $stockexitrequest->reference;
            // Mettre à jour les items via la relation
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $stock_exit_request_item = $stockexitrequest->items()->where('product_id', $item['product_id'])->first();
                    if ($stock_exit_request_item) {
                        $stock_exit_request_item->update([
                            'requested_quantity' => $item['requested_quantity'] ?? null,
                            'comment' => $item['comment'] ?? null,
                            'batch_number' => $item['batch_number'] ?? null,
                            'expiry_date' => $item['expiry_date'] ?? null,
                        ]);
                    } else {
                        $stockexitrequest->items()->create([
                            'product_id' => $item['product_id'],
                            'requested_quantity' => $item['requested_quantity'] ?? null,
                            'comment' => $item['comment'] ?? null,
                            'batch_number' => $item['batch_number'] ?? null,
                            'expiry_date' => $item['expiry_date'] ?? null,
                        ]);
                    }
                }
            }
            return $stockexitrequest;
        });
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



}