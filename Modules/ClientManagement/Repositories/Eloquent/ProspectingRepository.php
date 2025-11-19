<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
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
    use DynamicFilterable;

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

        $filterConfig = [
            'filter_text' => [
                // champs textuels recherchables
                'champs' => ['company_name', 'company_ifu', 'activity_sector'],
            ],
            'filter_equals' => [
                'champs' => ['client_type'],
            ],
            'filter_date_interval' => [
                [
                    'champ' => 'prospect_date',
                    'start' => 'start_date',
                    'end'   => 'end_date',
                ],
            ],
        ];

        $prospecting = $this->applyFiltersAndPaginate($request, $query, $filterConfig, 30);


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