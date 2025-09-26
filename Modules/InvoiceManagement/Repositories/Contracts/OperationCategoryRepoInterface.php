<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Modules\InvoiceManagement\Entities\OperationCategory;

interface OperationCategoryRepoInterface
{
    public function getAll();
    public function findById($uuid): OperationCategory;
    public function create($data): OperationCategory;
    public function update(OperationCategory $operation_category, $data): OperationCategory;
    public function delete(OperationCategory $operation_category): bool;
}