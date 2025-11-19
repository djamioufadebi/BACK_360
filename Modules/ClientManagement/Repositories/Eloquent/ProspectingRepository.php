<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Prospecting;
use Modules\ClientManagement\Repositories\Contracts\ProspectingRepoInterface;
use Modules\ClientManagement\Transformers\ProspectingResource;
use Modules\HRManagement\Entities\Employee;

class ProspectingRepository implements ProspectingRepoInterface
{
    use DynamicQueryTrait;

    public function getAll(Request $request)
    {
        return Prospecting::with(['creator', 'editor'])->latest()->get();
    }

    public function getEmployeeProspectings(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        $target = $user->target;
        if (!$target || !$target instanceof Employee) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }

        $employee = $target;

        $query = $employee->prospectings()->getQuery();

        $searchable = [
           'prospect_date',
            'client_type',
            'company_name',
            'company_ifu',
            'company_phone',
            'company_email',
            'company_address',
            'activity_sector',
            'representative_last_name',
            'representative_first_name',
            'representative_phone',
            'discussed_topics',
            'conclusion',
            'follow_up',
            'follow_up_date',
            'start_date',
            'end_date',
            'created_by',
            'updated_by',
            'num_account'
        ];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $prospecting  = $this->applyDynamicPagination($query, $request, $searchable);

        return ProspectingResource::collection($prospecting);
    }


    public function create($data): Prospecting
    {        
        return Prospecting::create($data);
    }

    public function findById($id): Prospecting
    {
        $prospecting = Prospecting::with(['creator', 'editor'])->find($id);
        if(!$prospecting){
            throw new ModelNotFoundException('Propection non trouvée');
        }
        return $prospecting;
    }

    public function findByUuid($uuid): Prospecting
    {
        $prospecting = Prospecting::with(['creator', 'editor'])->where('uuid', $uuid)->first();
        if(!$prospecting){
            throw new ModelNotFoundException('Propection non trouvée');
        }
        return $prospecting;
    }

    public function update(Prospecting $prospecting, $data): Prospecting
    {
        $prospecting->update($data);
        return $prospecting;
    }

    public function delete(Prospecting $prospecting): bool
    {
        return $prospecting->delete();
    }
}