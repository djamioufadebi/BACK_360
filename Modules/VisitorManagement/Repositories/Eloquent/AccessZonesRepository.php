<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Modules\VisitorManagement\Entities\AccessZone;
use Modules\VisitorManagement\Repositories\Contracts\AccessZoneInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Transformers\AccessZoneResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class AccessZonesRepository implements AccessZoneInterface
{
   
    public function all(Request $request) : AnonymousResourceCollection
    {
        $query = AccessZone::with('accessLogs');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        return AccessZoneResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id) : ?AccessZone
    {
        $access_zone = AccessZone::find($id);
        if (!$access_zone) {
            throw new ModelNotFoundException(' Access zone n\'est pas trouvé');
        }
        return $access_zone;
    }

    public function findByUuid(string $uuid) : ?AccessZone
    {
        $access_zone = AccessZone::where('uuid', $uuid)->first();
        if (!$access_zone) {
            throw new ModelNotFoundException(' Access zone n\'est pas trouvé');
        }
        return $access_zone;
    }

    public function create(array $data) : AccessZone
    {
        return AccessZone::create($data);
    }

    public function update(AccessZone $access_zone, array $data) : AccessZone
    {
        $access_zone->update($data);
        return $access_zone;
    }

    public function delete(AccessZone $access_zone) : bool
    {
        return $access_zone->delete();
    }

    public function disable(AccessZone $access_zone): AccessZone
    {
        if ($access_zone->is_disabled) {
            $this->update($access_zone, [
                'is_disabled' => false,
                'is_active' => false,
                'status' => 'disabled'
            ]);
            
        } else {
            $this->update($access_zone, [
                'is_disabled' => true,
                'is_active' => true,
                'status' => 'enabled'
            ]);
        }
        return $access_zone;
    }
}