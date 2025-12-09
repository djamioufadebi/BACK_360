<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\SparePartResource;
use Modules\FleetAndAssetManagement\Transformers\SparePartListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\SparePartInterface;

class SparePartRepository implements SparePartInterface
{
    use DynamicQueryTrait;

    public function all(Request $request) : AnonymousResourceCollection 
    {
        $spare_parts = SparePart::orderByDesc('created_at');

        $searchable = [
        'code',
        'name',
        'reference',
        'brand',
        'unit',
        'unit_price',
        'stock_quantity',
        'min_stock_alert',
        'supplier_id',
        'photo_url',
        'status',
        'created_by',
        'updated_by',
        ];

        $spare_parts->orderByDesc('created_at');
        $spare_parts = $this->applyDynamicSearch($spare_parts, $request, $searchable);

        $spare_parts = $this->applyDynamicPagination($spare_parts, $request, $searchable);
        return SparePartListResource::collection($spare_parts);
    }

    public function findById(int $id) : ?SparePart
    { 
        $spare_part = SparePart::with(['supplier','creator', 'editor'])->where('id',$id)->first();
        if(!$spare_part){
            throw new ModelNotFoundException('Pièce détachée non trouvée');
        }
        return $spare_part; 
    }

    public function findByUuid(string $uuid) : ?SparePart
    { 
        $spare_part = SparePart::with(['supplier','creator', 'editor'])->where('uuid',$uuid)->first();
        if(!$spare_part){
            throw new ModelNotFoundException('Pièce détachée non trouvée');
        }
        return $spare_part;
    }

    public function create(array $data) : SparePart
    { 
        return SparePart::create($data); 
    }

    public function update(SparePart $spare_part, array $data) : SparePart
    { 
        $spare_part->update($data); 
        return $spare_part->refresh(); 
    }

    public function delete(SparePart $spare_part): bool 
    { 
        //verifié si la pièce est utilisée dans un job de maintenance
        
        $spare_part->delete(); 
        return true;
    }

}