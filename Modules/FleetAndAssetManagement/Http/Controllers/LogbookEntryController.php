<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Services\LogbookEntryService;
use Modules\FleetAndAssetManagement\Transformers\LogbookEntryResource;
use Modules\FleetAndAssetManagement\Transformers\LogbookEntryListResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreLogbookEntryRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateLogbookEntryRequest;

/**
 * @group Gestion des entrées du carnet de bord
 *
 * Permet de gérer les entrées du carnet de bord des équipements : déplacements, fuel, anomalies, etc.
 */
class LogbookEntryController extends Controller
{
    public function __construct(protected LogbookEntryService $logbook_entry_service) {}

    /**
     * Liste des entrées du carnet de bord
     *
     * Retourne toutes les entrées du carnet de bord des équipements.
     *
     * @authenticated
     * @queryParam equipment_id integer nullable ID de l'équipement pour filtrer. Exemple: 12
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 25
     * @queryParam page integer nullable Numéro de page. Exemple: 1
     *
     * @response 200 {
     *   "message": "Liste des entrées",
     *   "meta": { "current_page": 1, "per_page": 25, "total": 100 }
     * }
     */
    public function index(Request $request) {
        $list = $this->logbook_entry_service->getAllLogbookEntries($request);
        return successResponse('Liste des carnets de bord', LogbookEntryListResource::collection($list));
    }

    /**
     * Ajouter une entrée au carnet de bord
     *
     * Permet d'ajouter une nouvelle entrée dans le carnet de bord d'un équipement.
     *
     * @authenticated
     * @bodyParam equipment_id integer required ID de l'équipement. Exemple: 12
     * @bodyParam driver_id integer required ID du conducteur. Exemple: 5
     * @bodyParam log_date string required Date du journal de bord. Exemple: 2025-12-01
     * @bodyParam site_id integer required ID du site. Exemple: 7
     * @bodyParam destination string required Destination du véhicule. Exemple: Paris
     * @bodyParam work_performed string required Travaux effectués. Exemple: Livraison de marchandises
     * @bodyParam odometer_start integer required Kilométrage de départ. Exemple: 12000
     * @bodyParam odometer_end integer required Kilométrage d'arrivée. Exemple: 12200
     * @bodyParam horameter_start integer required Horamètre de départ. Exemple: 150
     * @bodyParam horameter_end integer required Horamètre d'arrivée. Exemple: 160
     * @bodyParam fuel_added_liters integer required Quantité de carburant ajoutée. Exemple: 30
     * @bodyParam fuel_price_per_liter integer nullable Prix du carburant par litre. Exemple: 1.5
     * @bodyParam fuel_cost integer nullable Coût total du carburant. Exemple: 45
     * @bodyParam anomaly_reported boolean nullable Indique si une anomalie a été signalée. Exemple: true
     * @bodyParam observations string nullable Observations supplémentaires. Exemple: Aucun problème
     * @response 201 {
     *   "message": "Entrée ajoutée",
     * }
     */
    public function store(StoreLogbookEntryRequest $request) {
        $item = $this->logbook_entry_service->createLogbookEntry($request->validated());
        return successResponse('Entrée ajoutée', new LogbookEntryListResource($item));
    }

    /**
     * Détail d'une entrée de carnet de bord
     *
     * Retourne les détails d'une entrée spécifique du carnet de bord.
     *
     * @authenticated
     * @urlParam logbook_entry uuid required UUID de l'entrée du carnet de bord. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Détail de l'entrée",
     * }
     */
    public function show($logbook_entry) {
        $item = $this->logbook_entry_service->findByUuid($logbook_entry);
        return successResponse('Détail de l\'entrée', new LogbookEntryResource($item));
    }

    /**
     * Mettre à jour une entrée du carnet de bord
     *
     * Permet de modifier les informations d'une entrée dans le carnet de bord.
     *
     * @authenticated
     * @urlParam logbook_entry uuid required UUID de l'entrée du carnet de bord. Exemple: 3d2c1b0a-....
     * @bodyParam fuel_added_liters integer nullable Quantité de carburant ajoutée. Exemple: 40
     * @bodyParam fuel_price_per_liter integer nullable Prix du carburant par litre. Exemple: 1.6
     * @bodyParam anomaly_reported boolean nullable Indique si une anomalie a été signalée. Exemple: false
     *
     * @response 200 {
     *   "message": "Entrée mise à jour",

     * }
     */
    public function update(UpdateLogbookEntryRequest $request, $logbook_entry) {
        $item = $this->logbook_entry_service->updateLogbookEntry($logbook_entry, $request->validated());
        return successResponse('Entrée mise à jour', new LogbookEntryResource($item));
    }

    /**
     * Supprimer une entrée du carnet de bord
     *
     * Permet de supprimer une entrée spécifique du carnet de bord.
     *
     * @authenticated
     * @urlParam logbook_entry uuid required UUID de l'entrée du carnet de bord. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Entrée supprimée"
     * }
     */
    public function destroy($logbook_entry) {
        $this->logbook_entry_service->deleteLogbookEntry($logbook_entry);
        return successResponse('Entrée supprimée');
    }
}
