<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\ClientManagement\Entities\Segment;
use Modules\ClientManagement\Http\Requests\StoreSegmentRequest;
use Modules\ClientManagement\Http\Requests\UpdateSegmentRequest;
use Modules\ClientManagement\Services\SegmentService;
use Modules\ClientManagement\Transformers\SegmentResource;

/**
 * @group Gestion des Segments
 *
 * Ces points de terminaisons permettent de gérer les segments des clients.
 */
class SegmentController extends Controller
{
    public function __construct(protected SegmentService $segment_service) {}

    /**
     * Obtenir tous les segments
     *
     * Ce point de terminaison permet d'accéder à la liste des segments.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $segments = $this->segment_service->getAllSegments($request);

        return successResponse('Liste des segments', SegmentResource::collection($segments));
    }

    /**
     * Créer un segment
     *
     * Ce point de terminaison permet de créer un segment.
     *
     */
    public function store(StoreSegmentRequest $request)
    {
        $segment = $this->segment_service->createSegment($request->validated());
        return createdResponse('Segment enregistré avec succès', new SegmentResource($segment));
    }

    /**
     * Obtenir le détail d'un segment
     *
     * Ce point de terminaison permet d'avoir le détail d'une prospection.
     *
     * @authenticated
     *
     */
    public function show(Segment $segment)
    {
        $segment->loadMissing(['creator', 'editor']);
        return successResponse('Détail segment', new SegmentResource($segment));
    }


    /**
     * Obtenir la mise à jour d'un segment
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un segment.
     *     
     */
    public function update(UpdateSegmentRequest $request, Segment $segment)
    {
        $segment = $this->segment_service->updateSegment($segment, $request->validated());
        return successResponse('Segment mis à jour avec succès', new SegmentResource($segment));
    }

    /**
     * Obtenir la suppression d'un segment
     *
     * Ce point de terminaison permet de supprimer un segment.
     *
     * @authenticated
     */
    public function destroy(Segment $segment)
    {
        $this->segment_service->deleteSegment($segment);
        return successResponse('Segment supprimé avec succès');
    }

    /**
     * Changet le statut d'un segment
     *
     * Ce point de terminaison permet de changer le statut d'un segment.
     *
     * @authenticated
     */
    public function changeStatus(Request $request, Segment $segment)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'boolean'],
        ], [
            'status.required' => 'Le statut est obligatoire.'
        ]);

        $validator->validate();

        $status = $request->status;
        $segment = $this->segment_service->changeStatus($segment, $status);

        return successResponse('Statut du segment mis à jour avec succès', new SegmentResource($segment));
    }
}
