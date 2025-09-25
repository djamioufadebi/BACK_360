<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Repositories\Contracts\CashBoxRepositoryInterface;

class CashBoxRepository implements CashBoxRepositoryInterface
{
    public function all(): Collection
    {
        $cash_boxes = CashBox::orderBy('created_at', 'desc')->get();
        return $cash_boxes;
    }

    public function findByUuid($uuid): CashBox
    {
        $cash_box = CashBox::where('uuid', $uuid)->first();
        if(!$cash_box){
            throw new ModelNotFoundException('Caisse non trouvée');
        }
        return $cash_box;
    }

    public function findById($id): CashBox
    {
        $cash_box = CashBox::find();
        if(!$cash_box){
            throw new ModelNotFoundException('Caisse non trouvée');
        }
        return $cash_box;
    }

    public function create($data): CashBox
    {
        return CashBox::create($data);
    }

    public function update(CashBox $cash_box, $data): bool
    {
        return $cash_box->update($data);
    }

    public function delete(CashBox $cash_box): bool
    {
        return $cash_box->delete();
    }
}