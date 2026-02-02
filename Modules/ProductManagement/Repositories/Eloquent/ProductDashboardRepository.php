<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\SupplyDetail;
use Modules\ProductManagement\Entities\StockExitRequest;
use Modules\ProductManagement\Entities\SupplyAllocation;
use Modules\ProductManagement\Entities\StockExitRequestItem;

class ProductDashboardRepository 
{


    /**
     * Récupère toutes les statistiques du tableau de bord pour l'utilisateur connecté
     *
     * @param User $user Utilisateur authentifié
     * @param array $options Options supplémentaires (ex: limit pour les tops)
     * @return array
     */
    public function getDashboardStats(User $user, array $options = []): array
    {
        $employee = $user->target()->withTrashed()->first();

        if (!$employee) {
            return $this->zeroStats();
        }

        $employeeId = $employee->id;

        // Permissions globales
        $canViewAllStores = $user->hasPermissionTo('view_all_stores');
        $canViewAllOutgoingRequests = $user->hasPermissionTo('view_all_outgoing_requests');
        $canViewOutgoingByStore = $user->hasPermissionTo('view_outgoing_requests_by_store');

        // Magasins visibles pour l'employé
        $visibleStoreIds = $this->getVisibleStoreIds($employeeId, $canViewAllStores);

        return [
            'stores_count'              => $this->getStoresCount($visibleStoreIds),
            'products_count'            => $this->getProductsCount($visibleStoreIds),
            'stock_exit_requests_count' => $this->getPendingStockExitRequestsCount($visibleStoreIds, $canViewAllOutgoingRequests, $canViewOutgoingByStore),
            'stock_entry_requests_count'=> $this->getStockEntryRequestsCount($visibleStoreIds),

            'top_10_approvisionnements' => $this->getTop10Approvisionnes($visibleStoreIds, (int) ($options['limit'] ?? 10)),
            'top_10_ougoings'           => $this->getTop10Ougoings($visibleStoreIds, (int) ($options['limit'] ?? 10)),
            'top_10_out_of_stock'       => $this->getTop10OutOfStock($visibleStoreIds, (int) ($options['limit'] ?? 10)),
        ];
    }

    /**
     * Retourne 0 pour toutes les stats (cas employé sans profil ou sans accès)
     */
    private function zeroStats(): array
    {
        return [
            'stores_count'              => 0,
            'products_count'            => 0,
            'stock_exit_requests_count' => 0,
            'stock_entry_requests_count'=> 0,
            'top_10_approvisionnements' => [],
            'top_10_ougoings'           => [],
            'top_10_out_of_stock'       => [],
        ];
    }

    /**
     * Récupère les IDs des magasins visibles pour l'employé
     */
    private function getVisibleStoreIds(int $employeeId, bool $canViewAllStores): array
    {
        if ($canViewAllStores) {
            return Store::pluck('id')->toArray();
        }

        return Store::whereHas('assignedEmployees', function ($q) use ($employeeId) {
            $q->where('employee_id', $employeeId);
        })->pluck('id')->toArray();
    }

    // Cartes principales
    private function getStoresCount(array $visibleStoreIds): int
    {
        return count($visibleStoreIds);
    }

    private function getProductsCount(array $visibleStoreIds): int
    {
        if (empty($visibleStoreIds)) {
            return 0;
        }

        return ProductStore::whereIn('store_id', $visibleStoreIds)
            ->distinct('product_id')
            ->count('product_id');
    }

    private function getPendingStockExitRequestsCount(array $visibleStoreIds, bool $canViewAll, bool $canViewByStore): int
    {
        $query = StockExitRequest::where('status', 'pending');

        if (!$canViewAll) {
            if ($canViewByStore && !empty($visibleStoreIds)) {
                $query->whereIn('store_id', $visibleStoreIds);
            } else {
                return 0;
            }
        }

        return $query->count();
    }

    /**
     * Nombre total d'entrées de stock (lignes d'approvisionnement) pour les magasins visibles
     * On filtre via SupplyAllocation (qui a store_id) ou via Supply si tu comptes les bons de livraison
     */
    private function getStockEntryRequestsCount(array $visibleStoreIds): int
    {
        if (empty($visibleStoreIds)) {
            return 0;
        }

        //On compte les allocations par magasin
        return SupplyAllocation::whereIn('store_id', $visibleStoreIds)->count();
    }

    /**
     * TOP 10 articles les plus approvisionnés
     */
    private function getTop10Approvisionnes(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }
    
        return SupplyAllocation::query()
            ->whereIn('store_id', $visibleStoreIds)
            ->with([
                'supply_detail.product:id,name',     
                'store:id,reference'                 
            ])
            ->select('supply_detail_id', 'store_id')
            ->selectRaw('SUM(quantity_stored) as total_quantity')
            ->groupBy('supply_detail_id', 'store_id')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get()
            ->map(function ($allocation) {
                return [
                    'article'  => $allocation->supply_detail?->product?->name ?? '—',
                    'store'  => $allocation->store?->reference ?? '—',  
                    'quantity' => (int) $allocation->total_quantity,
                ];
            })
            ->toArray();
    }
    
    /**
     * TOP 10 articles les plus sortis
     */
    private function getTop10Ougoings(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }
    
        return StockExitRequestItem::query()
            ->whereHas('request', function ($q) use ($visibleStoreIds) {
                $q->whereIn('store_id', $visibleStoreIds)
                  ->where('status', 'approved');
            })
            ->with('product:id,name')
            ->select('product_id')
            ->selectRaw('SUM(delivered_quantity) as total_delivered')
            ->groupBy('product_id')
            ->orderByDesc('total_delivered')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'article'  => $item->product?->name ?? '—',
                    'quantity' => (int) $item->total_delivered,
                ];
            })
            ->toArray();
    }

    /**
     * TOP 10 articles en alerte / rupture
     * Critère : stock actuel (product_store.stock) <= stock_alert (products.stock_alert)
     */


    /**
     * TOP 10 produits en RUPTURE VRAIE (stock < stock_alert)
     * → Ne montre QUE les produits dont le stock est strictement inférieur au seuil d'alerte
     */
    private function getTop10OutOfStock(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }
    
        return ProductStore::query()
            ->whereIn('product_store.store_id', $visibleStoreIds)
            ->join('products', 'product_store.product_id', '=', 'products.id')
            ->whereColumn('product_store.stock', '<', 'products.stock_alert')
            ->whereNotNull('products.stock_alert')
            ->where('product_store.stock', '>=', 0)
            ->with(['store:id,reference'])
            ->select([
                'product_store.*',
                'products.name as product_name',
                'products.stock_alert'
            ])
            ->orderBy('product_store.stock', 'asc')
            ->limit($limit)
            ->get()
            ->map(function ($entry) {
                return [
                    'article'         => $entry->product_name ?? '—',
                    'store'           => $entry->store?->reference ?? '—',
                    'stock_current'   => (int) $entry->stock,
                    'alert_threshold' => (int) $entry->stock_alert,
                    'missing'         => (int) $entry->stock_alert - (int) $entry->stock,
                    'out_of_stock'    => $entry->stock < $entry->stock_alert,
                ];
            })
            ->toArray();
    }

}