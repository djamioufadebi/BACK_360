<?php

namespace Modules\AbsenceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AbsenceManagement\Services\AbsenceTypeService;
use Modules\AbsenceManagement\Http\Requests\StoreAbsenceTypeRequest;
use Modules\AbsenceManagement\Http\Requests\UpdateAbsenceTypeRequest;
use Modules\AbsenceManagement\Transformers\AbsenceTypeResource;
use Modules\AbsenceManagement\Entities\AbsenceType;

class AbsenceTypeController extends Controller
{
    public function __construct(protected AbsenceTypeService $absence_type_service) {}
   
    public function index(Request $request)
    {
        return successResponse('Types', $this->absence_type_service->getAll($request));
    }

    public function store(StoreAbsenceTypeRequest $request)
    {
        $type = $this->absence_type_service->createType($request->validated());
        return createdResponse('Type créé', new AbsenceTypeResource($type));
    }

    public function show(AbsenceType $type)
    {
        $type = $this->absence_type_service->findById($type->id);
        return successResponse('Type', new AbsenceTypeResource($type));
    }

    public function update(AbsenceType $type, UpdateAbsenceTypeRequest $request)
    {
        $type = $this->absence_type_service->updateType($type, $request->validated());
        return successResponse('Type mis à jour', new AbsenceTypeResource($type));
    }

    public function destroy(AbsenceType $type)
    {
        $this->absence_type_service->deleteType($type);
        return successResponse('Type supprimé');
    }
}
