<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\FuelRefill;
use Modules\FleetAndAssetManagement\Services\FuelRefillService;
use Modules\FleetAndAssetManagement\Transformers\FuelRefillResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreFuelRefillRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateFuelRefillRequest;

/**
 * @group Gestion des ravitaillements en carburant
 *
 * Gestion des ravitaillements en carburant pour les équipements.
 */
class FuelRefillController extends Controller
{
   public function __construct(protected FuelRefillService $fuel_refill_service) {}
   /**
     * Liste des ravitaillements en carburant
     *
     * Retourne la liste des ravitaillements effectués sur les équipements.
     *
     * @authenticated
     * @queryParam equipment_id integer nullable ID de l'équipement pour filtrer. Exemple: 5
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 25
     * @queryParam page integer nullable Numéro de page. Exemple: 1
     *
     * @response 200 {
     *   "message": "Liste des ravitaillements",
     *   "meta": { "current_page": 1, "per_page": 25, "total": 100 }
     * }
     */
    public function index(Request $request) {
        $list = $this->fuel_refill_service->getAllRefills($request);
        return successResponse('Liste des ravitaillements', FuelRefillResource::collection($list));
    }

    /**
     * Ajouter un ravitaillement en carburant
     *
     * Permet d'ajouter un ravitaillement en carburant pour un équipement spécifique.
     *
     * @authenticated
     * @bodyParam equipment_uuid string required UUID de l'équipement. 
     * @bodyParam date string required Date du ravitaillement. Exemple: 2025-11-21
     * @bodyParam liters number required Quantité de carburant. Exemple: 60
     * @bodyParam price_per_liter number nullable Prix par litre. Exemple: 1.4
     * @bodyParam supplier_uuid string nullable uuid du fournisseur du carburant. Exemple: Station A
     * @bodyParam odometer_at_refill integer nullable Kilométrage lors du ravitaillement. Exemple: 15040
     * @bodyParam added_by integer nullable ID de l'utilisateur ajoutant l'information. Exemple: 1
     * @bodyParam receipt file nullable Reçu du ravitaillement (PDF, JPG, JPEG, PNG).
     *
     * @response 201 {
     *   "message": "Ravitaillement ajouté"
     * }
     */
    public function store(StoreFuelRefillRequest $request) {
        $item = $this->fuel_refill_service->createRefill($request->validated());
        return successResponse('Ravitaillement ajouté', new FuelRefillResource($item));
    }

    /**
     * Détail d'un ravitaillement
     *
     * Affiche les détails d'un ravitaillement spécifique.
     *
     * @authenticated
     * @urlParam fuel_refill uuid required UUID du ravitaillement. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Détail ravitaillement",
     * }
     */
    public function show(FuelRefill $fuel_refill) {
        $item = $this->fuel_refill_service->findById($fuel_refill->id);
        return successResponse('Détail ravitaillement', new FuelRefillResource($item));
    }

    /**
     * Mettre à jour un ravitaillement
     *
     * Permet de modifier les informations d'un ravitaillement en carburant.
     *
     * @authenticated
     * @urlParam fuel_refill uuid required UUID du ravitaillement. Exemple: 3d2c1b0a-....
     * @bodyParam liters number nullable Quantité de carburant. Exemple: 70
     * @bodyParam price_per_liter number nullable Prix par litre. Exemple: 1.5
     * @bodyParam supplier_uuid string nullable uuid du fournisseur du carburant. Exemple: Station B
     * @bodyParam odometer_at_refill integer nullable Kilométrage lors du ravitaillement. Exemple: 15040
     * @bodyParam added_by integer nullable ID de l'utilisateur ajoutant l'information. Exemple: 1
     * @bodyParam receipt file nullable Reçu du ravitaillement (PDF, JPG, JPEG, PNG).
     *
     * @response 200 {
     *   "message": "Ravitaillement mis à jour",
     * }
     */
    public function update(UpdateFuelRefillRequest $request, FuelRefill $fuel_refill) {
        $item = $this->fuel_refill_service->updateRefill($fuel_refill, $request->validated());
        return successResponse('Ravitaillement mis à jour', new FuelRefillResource($item));
    }

    /**
     * Supprimer un ravitaillement
     *
     * Permet de supprimer un ravitaillement spécifique.
     *
     * @authenticated
     * @urlParam fuel_refill uuid required UUID du ravitaillement. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Ravitaillement supprimé"
     * }
     */
    public function destroy(FuelRefill $fuel_refill) {
        $this->fuel_refill_service->deleteRefill($fuel_refill);
        return successResponse('Ravitaillement supprimé');
    }

}
