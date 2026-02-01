<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\StockExitRequest;
use Modules\ProductManagement\Entities\SupplyAllocation;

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
            // Cartes principales
            'stores_count'              => $this->getStoresCount($visibleStoreIds),
            'products_count'            => $this->getProductsCount($visibleStoreIds),
            'stock_exit_requests_count' => $this->getPendingStockExitRequestsCount($visibleStoreIds, $canViewAllOutgoingRequests, $canViewOutgoingByStore),
            'stock_entry_requests_count'=> $this->getStockEntryRequestsCount($visibleStoreIds), // À implémenter selon ton modèle

            // Tops 10 (limite configurable)
            'top_10_approvisionnes'     => $this->getTop10Approvisionnes($visibleStoreIds, (int) ($options['limit'] ?? 10)),
            'top_10_sortis'             => $this->getTop10Sortis($visibleStoreIds, (int) ($options['limit'] ?? 10)),
            'top_10_en_rupture'         => $this->getTop10EnRupture($visibleStoreIds, (int) ($options['limit'] ?? 10)),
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
            'top_10_approvisionnes'     => [],
            'top_10_sortis'             => [],
            'top_10_en_rupture'         => [],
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

    // Cartes principales (comptages simples)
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

    // À implémenter selon ton modèle d'entrée de stock
    private function getStockEntryRequestsCount(array $visibleStoreIds): int
    {
        // Exemple fictif - adapte selon ta table réelle
        return 0;
    }

    // Tops 10 (avec jointures et group by)
    private function getTop10Approvisionnes(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }

        return SupplyAllocation::query()
            ->selectRaw('products.name, stores.name as store_name, SUM(supply_allocations.quantity) as total')
            ->join('products', 'supply_allocations.product_id', '=', 'products.id')
            ->join('stores', 'supply_allocations.store_id', '=', 'stores.id')
            ->whereIn('supply_allocations.store_id', $visibleStoreIds)
            ->groupBy('products.id', 'stores.id')
            ->orderByDesc('total')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'article'   => $item->name,
                    'magasin'   => $item->store_name,
                    'quantite'  => (int) $item->total,
                ];
            })
            ->toArray();
    }

    private function getTop10Sortis(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }

        return DB::table('stock_exit_request_items')
            ->join('stock_exit_requests', 'stock_exit_request_items.stock_exit_request_id', '=', 'stock_exit_requests.id')
            ->join('products', 'stock_exit_request_items.product_id', '=', 'products.id')
            ->join('stores', 'stock_exit_requests.store_id', '=', 'stores.id')
            ->whereIn('stock_exit_requests.store_id', $visibleStoreIds)
            ->where('stock_exit_requests.status', 'approved')
            ->selectRaw('products.name, stores.name as store_name, SUM(stock_exit_request_items.delivered_quantity) as total')
            ->groupBy('products.id', 'stores.id')
            ->orderByDesc('total')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'article'   => $item->name,
                    'magasin'   => $item->store_name,
                    'quantite'  => (int) $item->total,
                ];
            })
            ->toArray();
    }

    private function getTop10EnRupture(array $visibleStoreIds, int $limit): array
    {
        if (empty($visibleStoreIds)) {
            return [];
        }

        return ProductStore::query()
            ->selectRaw('products.name, stores.name as store_name, product_store.stock')
            ->join('products', 'product_store.product_id', '=', 'products.id')
            ->join('stores', 'product_store.store_id', '=', 'stores.id')
            ->whereIn('product_store.store_id', $visibleStoreIds)
            ->where('product_store.stock', '<=', 10) // seuil configurable
            ->orderBy('product_store.stock', 'asc')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'article'   => $item->name,
                    'magasin'   => $item->store_name,
                    'stock'     => (int) $item->stock,
                ];
            })
            ->toArray();
    }

}