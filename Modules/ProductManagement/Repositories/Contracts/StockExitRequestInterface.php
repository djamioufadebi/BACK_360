<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\StockExitRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface StockExitRequestInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?StockExitRequest;
    public function findByUuid(string $uuid): ?StockExitRequest;
    public function create(array $data): StockExitRequest;
    public function update(StockExitRequest $stock_exit_request, array $data): StockExitRequest;
    public function delete(StockExitRequest $stock_exit_request): bool;
}