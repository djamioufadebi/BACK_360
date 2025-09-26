<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\InvoiceManagement\Entities\OperationCategory;
use Modules\InvoiceManagement\Repositories\Contracts\OperationCategoryRepoInterface;

class OperationCategoryRepository implements OperationCategoryRepoInterface
{
    public function getAll()
    {
        return OperationCategory::with('creator')->get();
    }

    public function findById($uuid): OperationCategory
    {
        $operation_category = OperationCategory::where('uuid', $uuid)->first();
        if (!$operation_category) {
            throw new ModelNotFoundException('Catgéorie d\'opération non trouvée');
        }
        return $operation_category;
    }

    public function create($data): OperationCategory
    {
        $data['name'] = strtoupper($data['name']);
        return OperationCategory::create($data);
    }

    public function update(OperationCategory $operation_category, $data): OperationCategory
    {
        $operation_category->update($data);
        return $operation_category;
    }

    public function delete(OperationCategory $operation_category): bool
    {
        if($operation_category->name === 'FACTURES'){
            throw new BusinessRuleException('Impossible de supprimer cette catégorie. Elle est une catégorie de base.');
        }
        return $operation_category->delete();
    }
}
