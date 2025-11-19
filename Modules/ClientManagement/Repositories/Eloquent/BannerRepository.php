<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Banner;
use Modules\ClientManagement\Repositories\Contracts\BannerRepoInterface;
use Modules\ClientManagement\Transformers\BannerResource;
use Modules\HRManagement\Entities\Employee;

class BannerRepository implements BannerRepoInterface
{
    use DynamicFilterable;

    public function getAll(Request $request)
    {
        return Banner::with(['creator', 'editor'])->latest()->get();
    }

    public function getEmployeeBanners(Request $request): AnonymousResourceCollection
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

        $query = $employee->appointments()->getQuery();

        $filter_config = [
            'filter_text' => [
                // champs textuels recherchables
                'champs' => ['title'],
            ],
            'filter_equals' => [
                'champs' => ['status'],
            ],
            
        ];

        $appointments = $this->applyFiltersAndPaginate($request, $query, $filter_config);


        return BannerResource::collection($appointments);
    }


    public function create($data): Banner
    {
        return Banner::create($data);
    }

    public function findById($id): Banner
    {
        $banner = Banner::with(['creator', 'editor'])->find($id);
        if (!$banner) {
            throw new ModelNotFoundException('Rendez-vous non trouvé');
        }
        return $banner;
    }

    public function findByUuid($uuid): Banner
    {
        $banner = Banner::with(['creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$banner) {
            throw new ModelNotFoundException('Rendez-vous non trouvé');
        }
        return $banner;
    }

    public function update(Banner $banner, $data): Banner
    {
        $banner->update($data);
        return $banner;
    }

    public function delete(Banner $banner): bool
    {
        return $banner->delete();
    }

}