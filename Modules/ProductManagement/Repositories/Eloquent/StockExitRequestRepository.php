<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\BusinessRuleException;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\ProductStore;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\StockExitRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Transformers\StockExitRequestResource;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Transformers\StockExitRequestListResource;
use Modules\ProductManagement\Repositories\Contracts\StockExitRequestInterface;

class StockExitRequestRepository implements StockExitRequestInterface
{
    public function __construct(
        private ProductRepository $product_repository
    ) {}
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = StockExitRequest::with(['beneficiary']);

        $searchable = [
            'beneficiary_id', 'reason', 'project_code',
            'rejected_by', 'destination', 'approved_by',
            'status', 'rejection_reason', 'created_by', 
            'rejected_at','approved_at',
            'updated_by'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $stock_exit_requests = $this->applyDynamicPagination($q, $request, $searchable);

        return StockExitRequestListResource::collection($stock_exit_requests);
    }

    public function findById(int $id): ?StockExitRequest
    {
        $stock_exit_request = StockExitRequest::with([
            'beneficiary',
            'store',
            'destinationSite', 
            'approver', 
            'rejectedBy', 
            'items.product', 
            'creator', 
            'editor', 
            'parentRequest' => function ($query) {
                $query->with([
                    'beneficiary',
                    'approver',
                    'rejectedBy',
                    'store',
                    'destinationSite',
                    'items.product',
                    'creator',
                    'editor',
                ]);
            },])->find($id);
        if (! $stock_exit_request) {
            throw new ModelNotFoundException('Demande de sortie de stock non trouvée');
        }
        return $stock_exit_request;
    }

    public function findByUuid(string $uuid): ?StockExitRequest
    {
        $stock_exit_request = StockExitRequest::with([
            'beneficiary',
            'approver',
            'rejectedBy',
            'store',
            'destinationSite',
            'items.product',
            'creator',
            'editor',
            'parentRequest' => function ($query) {
                $query->with([
                    'beneficiary',
                    'approver',
                    'rejectedBy',
                    'store',
                    'destinationSite',
                    'items.product',
                    'creator',
                    'editor',
                ]);
            },
        ])->where('uuid', $uuid)->firstOrFail();
        if (!$stock_exit_request) {
            throw new ModelNotFoundException('Demande de sortie de stock non trouvée');
        }

        return $stock_exit_request;
    }

    public function create(array $data): StockExitRequest
    {
        return StockExitRequest::create($data);
    }

    public function update(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        $stock_exit_request->update($data);

        return $stock_exit_request->refresh();
    }

    public function delete(StockExitRequest $stock_exit_request): bool
    {
        return DB::transaction(function () use ($stock_exit_request) {

            // supprimer les items
            $stock_exit_request->items()->delete();

            $stock_exit_request->delete();

            return true;
        });
    }

    public function validateStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {

        //verifier que la demande est dejà validée, on ne peut pas la réjeter
        if ($stock_exit_request->status == 'approved') {
            throw new BusinessRuleException('La demande de sortie est déjà validée. Vous ne pouvez plus la valider ou la réjeter');
        }
        // si la demande n'est pas en statut "in-validation", on ne peut pas la valider
        if ($stock_exit_request->status !== 'in-validation') {
            throw new BusinessRuleException('La demande de sortie n\'est pas encore préparée pour validation');
        }



            return DB::transaction(function () use ($stock_exit_request, $data) {

                if ($data['status'] === 'approved') {
                    $this->decrementStock($stock_exit_request);
        
                    $stock_exit_request->update([
                        'decision'          => $data['decision'] ?? 'Approuvée',
                        'status'            => 'approved',
                        'approved_at'       => now(),
                        'approved_by'       => auth()->id(),
                        'rejected_by'       => null,
                        'rejected_at'       => null,
                        'rejection_reason'  => null,
                    ]);

                    //delivered_quantity
                    foreach ($stock_exit_request->items as $item) {
                        //prendre requested_quantity si delivered_quantity n'est pas fourni
                        $deliveredQty = (float) ($data['items'][$item->id]['delivered_quantity'] ?? $item->requested_quantity);
        
                        // Mettre à jour l'item avec la quantité réellement livrée
                        $item->update([
                            'delivered_quantity' => $deliveredQty,
                        ]);
                    }
                    
     
                } 
                elseif ($data['status'] === 'rejected') {
                    if (empty(trim($data['rejection_reason'] ?? ''))) {
                        throw new BusinessRuleException('Le motif de rejet est obligatoire.');
                    }

                    // remettre delivered_quantity à null si rejet
                    foreach ($stock_exit_request->items as $item) {
                        $item->update([
                            'delivered_quantity' => null,
                        ]);
                    }
        
                    $stock_exit_request->update([
                        'decision'          => $data['decision'] ?? 'Rejetée',
                        'status'            => 'rejected',
                        'rejected_at'       => now(),
                        'rejected_by'       => auth()->id(),
                        'approved_by'       => null,
                        'approved_at'       => null,
                        'rejection_reason'  => trim($data['rejection_reason']),
                    ]);
                }
        
                return $stock_exit_request->refresh(['items', 'store', 'beneficiary']);
            });
    }

    private function decrementStock(StockExitRequest $request): void
    {
        DB::transaction(function () use ($request) {
        foreach ($request->items as $item) {
            $productId = $item->product_id;
            $quantityToRemove = (float) ($item->delivered_quantity ?? $item->requested_quantity ?? 0);

            $productStore = $this->getProductStore($productId, $request->store_id);

            $product = $this->product_repository->findById($productId);

            if ($productStore->stock < $quantityToRemove) {
                throw new BusinessRuleException(
                    "Stock insuffisant lors du déstockage final (produit {$product->name}, référence {$product->reference}). " .
                    "Requis: {$quantityToRemove} | Disponible: {$productStore->stock}"
                );
            }

            $oldStock = $productStore->stock;
            
            $productStore->decrement('stock', $quantityToRemove);

                $lowStockThreshold = 10; // Peut venir d'une config
                if ($productStore->stock <= $lowStockThreshold) {
                    // On va déclencher un event/job pour notifier le responsable stock, après
                }
            }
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


    public function rejectStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        $stock_exit_request->update([
            'decision' => $data['decision'] ?? null,
            'status' => 'rejected',
            'rejected_at'  => now(),
            'rejection_reason' => $data['rejection_reason'] ?? null,
        ]);

        return $stock_exit_request->refresh();
    }

    public function getPendingStockExitRequests(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employee = getConnectedEmployee();
        $employeeId = $employee->id;

        $canViewAllOutgoingRequests = $user->hasPermissionTo('view_all_outgoing_requests');
        $canViewOutgoingRequestsByAssignedStore = $user->hasPermissionTo('view_outgoing_requests_by_store');

        $stockExitRequests = StockExitRequest::where('status', 'pending')->with(['items.product', 'approver', 'rejectedBy', 'beneficiary', 'store', 'destinationSite', 'creator', 'editor', 'parentRequest']);

        if (!$canViewAllOutgoingRequests) {
            // Sinon, s'il a 'view_outgoing_requests_by_store', il voit seulement les demandes de son magasin assigné
            if ($canViewOutgoingRequestsByAssignedStore) {
                // Récupérer les magasins assignés à l'employé connecté
                $assignedStoreIds = Store::whereHas('assignedEmployees', function ($query) use ($employeeId) {
                    $query->where('employee_id', $employeeId);
                })->pluck('id')->toArray();

                if (empty($assignedStoreIds)) {
                    throw new BusinessRuleException('Vous n\'êtes assigné à aucun magasin pour visualiser les demandes.');
                }

                $stockExitRequests->whereIn('store_id', $assignedStoreIds);
            } else {
                // Pas de permission → exception claire
                throw new BusinessRuleException('Vous n\'avez pas les droits pour visualiser les demandes en validation.');
            }
        }

        $stockExitRequests->orderByDesc('created_at');

        $searchable = [
            'beneficiary_id', 
            'stock_exit_request_id',
            'observations',
            'reason', 
            'project_code', 
            'decision', 
            'beneficiary_name', 
            'approved_at', 
            'reference',
            'destination', 
            'approved_by', 
            'rejected_by', 
            'rejected_at',  
            'status', 
            'rejection_reason', 
            'created_by', 
            'updated_by',
            'store_id', 
            'destination_site_id',
        ];

        $query = $this->applyDynamicSearch($stockExitRequests, $request, $searchable);

        $stockExitRequests = $this->applyDynamicPagination($query, $request, $searchable);

        return StockExitRequestResource::collection($stockExitRequests);
    }


    public function getInValidationStockExitRequests(Request $request): AnonymousResourceCollection
    {

        $user = Auth::user();
        $employee = getConnectedEmployee();
        $employeeId = $employee->id;

        $canViewAllOutgoingRequests = $user->hasPermissionTo('view_all_outgoing_requests');
        $canViewOutgoingRequestsByAssignedStore = $user->hasPermissionTo('view_outgoing_requests_by_store');

        
        $stockExitRequests = StockExitRequest::where('status', 'in-validation')->whereNotNull('stock_exit_request_id')
            ->with(['items.product', 'beneficiary', 'approver', 'rejectedBy', 'store', 
            'destinationSite', 'creator', 'editor', 'parentRequest']);

            
        if (!$canViewAllOutgoingRequests) {
            // Sinon, s'il a 'view_outgoing_requests_by_store', il voit seulement les demandes de son magasin assigné
            if ($canViewOutgoingRequestsByAssignedStore) {
                // Récupérer les magasins assignés à l'employé connecté
                $assignedStoreIds = Store::whereHas('assignedEmployees', function ($query) use ($employeeId) {
                    $query->where('employee_id', $employeeId);
                })->pluck('id')->toArray();

                if (empty($assignedStoreIds)) {
                    throw new BusinessRuleException('Vous n\'êtes assigné à aucun magasin pour visualiser les demandes.');
                }

                $stockExitRequests->whereIn('store_id', $assignedStoreIds);
            } else {
                // Pas de permission → exception claire
                throw new BusinessRuleException('Vous n\'avez pas les droits pour visualiser les demandes en validation.');
            }
        }

        $stockExitRequests->orderByDesc('created_at');

        $searchable = [
            'beneficiary_id', 
            'stock_exit_request_id',
            'observations',
            'reason', 
            'project_code', 
            'decision', 
            'beneficiary_name', 
            'approved_at', 
            'reference',
            'destination', 
            'approved_by', 
            'rejected_by', 
            'rejected_at',  
            'status', 
            'rejection_reason', 
            'created_by', 
            'updated_by',
            'store_id', 
            'destination_site_id',
            ];

        $query = $this->applyDynamicSearch($stockExitRequests, $request, $searchable);
    
        $stockExitRequests = $this->applyDynamicPagination($query, $request, $searchable);

        return StockExitRequestResource::collection($stockExitRequests);
    }

}
