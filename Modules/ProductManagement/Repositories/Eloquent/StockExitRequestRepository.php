<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\StockExitRequest;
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
        $stock_exit_request = StockExitRequest::with(['beneficiary','store',
            'destinationSite', 'approver', 'rejectedBy', 'items.product', 'creator', 'editor'])->find($id);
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

        //verifier que la demande est en statut "in-validation"
        if ($stock_exit_request->status !== 'in-validation') {
            throw new BusinessRuleException('La demande de sortie n\'est pas encore préparée pour validation');
        }

        if ($data['status'] == 'approved') {
            $stock_exit_request->update([
                'decision' => $data['decision'] ?? null,
                'status' => $data['status'] ?? 'approved',
                'approved_at'  => now(),
                'approved_by'=> auth()->user()->id,
                'rejected_by'=> null,
                'rejected_at'  => null,
                'rejection_reason' => null,
            ]);
        } elseif ($data['status'] == 'rejected' && !empty($data['rejection_reason'])) {

            $stock_exit_request->update([
                'decision' => $data['decision'] ?? null,
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by'=> auth()->user()->id,
                'approved_by'=> null,
                'validated_at' => null,
                'rejection_reason' => $data['rejection_reason'] ,
            ]);
        }

        return $stock_exit_request->refresh();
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
        $stockExitRequests = StockExitRequest::where('status', 'pending')
            ->with(['items.product', 'requestedBy', 'approvedBy', 'rejectedBy']);

        $stockExitRequests->orderByDesc('created_at');

        $query = $this->applyDynamicSearch($stockExitRequests, $request, []);

        $stockExitRequests = $this->applyDynamicPagination($query, $request, []);

        return StockExitRequestListResource::collection($stockExitRequests);
    }

    public function getInValidationStockExitRequests(Request $request): AnonymousResourceCollection
    {
        $stockExitRequests = StockExitRequest::where('status', 'in-validation')
            ->with(['items.product', 'requestedBy', 'approvedBy', 'rejectedBy']);

        $stockExitRequests->orderByDesc('created_at');

        $query = $this->applyDynamicSearch($stockExitRequests, $request, []);
    
        $stockExitRequests = $this->applyDynamicPagination($query, $request, []);

        return StockExitRequestListResource::collection($stockExitRequests);
    }

}
