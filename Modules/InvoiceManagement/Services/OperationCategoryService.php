<?php

namespace Modules\InvoiceManagement\Services;

use Modules\InvoiceManagement\Entities\OperationCategory;
use Modules\InvoiceManagement\Repositories\Eloquent\OperationCategoryRepository;

class OperationCategoryService
{
    public function __construct(protected OperationCategoryRepository $operation_category_repository) {}

    public function getAllOperationCategories()
    {
        return $this->operation_category_repository->getAll();
    }

    public function findOperationCategoryByUuid($uuid): OperationCategory
    {
        return $this->operation_category_repository->findById($uuid);
    }

    public function createOperationCategory($data): OperationCategory
    {
        return $this->operation_category_repository->create($data);
    }

    public function updateOperationCategory(OperationCategory $operation_category, $data): OperationCategory
    {
        return $this->operation_category_repository->update($operation_category, $data);
    }

    public function deleteOperationCategory(OperationCategory $operation_category): bool
    {
        return $this->operation_category_repository->delete($operation_category);
    }
}
