<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Modules\FleetAndAssetManagement\Services\AnomalyService;
use Modules\FleetAndAssetManagement\Transformers\AnomalyResource;
use Modules\FleetAndAssetManagement\Transformers\AnomalyListResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreAnomalyRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateAnomalyRequest;

/**
 * @group Gestion des anomalies des équipements
 *
 * Permet de signaler et de gérer les anomalies sur les équipements pendant leurs opérations.
 */
class AnomalyController extends Controller
{
    public function __construct(protected AnomalyService $anomaly_service) {}

    /**
     * Liste des anomalies
     *
     * Retourne la liste des anomalies signalées sur les équipements.
     *
     * @authenticated
     *
     * @queryParam equipment_id integer nullable ID de l'équipement pour filtrer. Exemple: 12
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 25
     * @queryParam page integer nullable Numéro de page. Exemple: 1
     *
     * @response 200 {
     *   "message": "Liste des anomalies",
     *   "meta": { "current_page": 1, "per_page": 25, "total": 100 }
     * }
     */
    public function index(Request $request)
    {
        $list = $this->anomaly_service->getAllAnomalies($request);

        return successResponse('Liste des anomalies', AnomalyListResource::collection($list));
    }

    /**
     * Ajouter une anomalie
     *
     * Permet de signaler une anomalie sur un équipement.
     *
     * @authenticated
     *
     * @bodyParam equipment_id integer required ID de l'équipement. Exemple: 12
     * @bodyParam logbook_entry_id integer required ID de l'entrée du carnet de bord associée. Exemple: 5
     * @bodyParam title string required Titre de l'anomalie. Exemple: Problème moteur
     * @bodyParam description string required Description détaillée. Exemple: Le moteur ne démarre pas.
     * @bodyParam severity string required Gravité de l'anomalie. Exemple: critical
     * @bodyParam status string required Statut de l'anomalie. Exemple: open
     *
     * @response 201 {
     *   "message": "Anomalie ajoutée",
     * }
     */
    public function store(StoreAnomalyRequest $request)
    {
        $item = $this->anomaly_service->createAnomaly($request->validated());
        return successResponse('Anomalie ajoutée', new AnomalyListResource($item));
    }

    /**
     * Détail d'une anomalie
     *
     * Retourne les détails d'une anomalie spécifique signalée sur un équipement.
     *
     * @authenticated
     *
     * @urlParam anomaly uuid required UUID de l'anomalie. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Détail anomalie",
     * }
     */
    public function show(Anomaly $anomaly)
    {
        $item = $this->anomaly_service->findById($anomaly->id);

        return successResponse('Détail anomalie', new AnomalyResource($item));
    }

    /**
     * Mettre à jour une anomalie
     *
     * Permet de modifier l'état ou d'autres détails d'une anomalie.
     *
     * @authenticated
     *
     * @urlParam anomaly uuid required UUID de l'anomalie. Exemple: 3d2c1b0a-....
     *
     * @bodyParam status string nullable Statut de l'anomalie. Exemple: resolved
     * @bodyParam resolved_at string nullable Date de résolution. Exemple: 2025-12-01
     * @bodyParam resolved_by integer nullable ID de l'employé ayant résolu l'anomalie. Exemple: 3
     *
     * @response 200 {
     *   "message": "Anomalie mise à jour"
     * }
     */
    public function update(UpdateAnomalyRequest $request, Anomaly $anomaly)
    {
        $item = $this->anomaly_service->updateAnomaly($anomaly, $request->validated());
        return successResponse('Anomalie mise à jour', new AnomalyListResource($item));
    }

    /**
     * Supprimer une anomalie
     *
     * Permet de supprimer une anomalie signalée.
     *
     * @authenticated
     *
     * @urlParam anomaly uuid required UUID de l'anomalie. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Anomalie supprimée"
     * }
     */
    public function destroy(Anomaly $anomaly)
    {
        $this->anomaly_service->deleteAnomaly($anomaly);
        return successResponse('Anomalie supprimée');
    }
}
