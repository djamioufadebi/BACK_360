<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\StockRemoval;
use Modules\ProductManagement\Repositories\Contracts\StockRemovalRepositoryInterface;
use Modules\ProductManagement\Transformers\StockRemovalResource;

class StockRemovalRepository implements StockRemovalRepositoryInterface
{
    public function getStockRemovals(Request $request): AnonymousResourceCollection
    {
        $query = StockRemoval::query();
        $query->with(['store', 'receiver', 'stock_removal_details', 'stock_removal_details.product']);
        $stock_removals = customMultipleResearch($query, $request->all(), ['reference']);
        return StockRemovalResource::collection($stock_removals);
    }

    public function getStockRemovalByUuid($uuid): StockRemoval
    {
        $stock_removal = StockRemoval::with('store', 'receiver', 'stock_removal_details')->where('uuid', $uuid)->first();
        if(!$stock_removal){
            throw new ModelNotFoundException("Sortie de stock non trouvée");
        }
        return $stock_removal;
    }


    public function create($data): StockRemoval
    {
        return StockRemoval::create($data);
    }

    public function update($uuid, $data): StockRemoval
    {
        $stock_removal = $this->getStockRemovalByUuid($uuid);
        $stock_removal->update($data);
        return $stock_removal;
    }

    public function delete($uuid): bool
    {
        $stock_removal = $this->getStockRemovalByUuid($uuid);
        return $stock_removal->delete();
    }


    public function getStockRemovalsDetails($stock_removal){
       // Log::info($stock_removal->stock_removal_details()->get());
        return $stock_removal->stock_removal_details()->get();
    }

    public function setStatus(StockRemoval $stock_removal, $status): bool
    {
        $stock_removal->status = $status;
        return $stock_removal->save();
    }
}