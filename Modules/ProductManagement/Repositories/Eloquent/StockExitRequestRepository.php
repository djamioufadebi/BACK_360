<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\StockExitRequest;
use Modules\ProductManagement\Enums\StockExitRequestStatus;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Transformers\StockExitRequestListResource;
use Modules\ProductManagement\Repositories\Contracts\StockExitRequestInterface;

class StockExitRequestRepository implements StockExitRequestInterface
{
     use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = StockExitRequest::with(['beneficiary']);

        $searchable = [
            'beneficiary_id', 'reason', 'project_code',
        'destination', 'approved_by', 'status', 'rejection_reason', 'created_by', 'updated_by'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $stock_exit_requests = $this->applyDynamicPagination($q, $request, $searchable);

        return StockExitRequestListResource::collection($stock_exit_requests);
    }

    public function findById(int $id): ?StockExitRequest
    {
        $stock_exit_request = StockExitRequest::with(['beneficiary', 'approver', 'items.product', 'creator', 'editor'])->find($id);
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
            'items.product',  
            'creator',
            'editor'
        ])->where('uuid', $uuid)->firstOrFail();
         if (! $stock_exit_request) {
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

            //supprimer les items
            $stock_exit_request->items()->delete();

            $stock_exit_request->delete();
            return true;
        });
    }


    public function validateStockExitRequest(StockExitRequest $stock_exit_request, array $data): StockExitRequest
    {
        $stock_exit_request->update([
            'decision' => $data['decision'] ?? null,
            'status' => $data['status'],
            'rejection_reason' => $data['rejection_reason'] ?? null,
        ]);
       
        return $stock_exit_request->refresh();
    }

}