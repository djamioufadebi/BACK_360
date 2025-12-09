<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Modules\FleetAndAssetManagement\Services\SparePartService;
use Modules\FleetAndAssetManagement\Transformers\SparePartResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreSparePartRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateSparePartRequest;

/**
 * @group Gestion des pièces détachées (Spare Parts)
 *
 * API pour gérer le catalogue des pièces détachées : création, lecture, mise à jour et suppression.
 * Toutes les routes attendent une authentification (middleware auth:api).
 */
class SparePartController extends Controller
{
    public function __construct(protected SparePartService $spare_part_service) {}

    /**
     * Liste des pièces détachées
     *
     * Retourne une liste paginée des pièces détachées. Supporte recherche simple et pagination.
     *
     * @authenticated
     * @queryParam q string nullable Terme de recherche appliqué sur nom/code/reference. Exemple: filtre. 
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 25
     * @queryParam page integer nullable Numéro de page. Exemple: 1
     *
     * @response 200 {
     *   "message": "Liste des pièces",
     *   "data": [
     *     {
     *       "id": 7,
     *       "uuid": "3d2c1b0a-....",
     *       "code": "FLT-01",
     *       "name": "Filtre à huile",
     *       "stock_quantity": 50
     *     }
     *   ],
     *   "meta": { "current_page": 1, "per_page": 25, "total": 120 }
     * }
     */
    public function index(Request $request) {
        $list = $this->spare_part_service->getAllSparePart($request);
        return successResponse('Liste des pièces', SparePartResource::collection($list));
    }

    /**
     * Créer une pièce détachée
     *
     * Crée une nouvelle pièce. Vous pouvez fournir `supplier_uuid` et `site_uuid` (s'ils existent)
     * et la FormRequest les convertira en `supplier_id` / `site_id`.
     *
     * @authenticated
     * @bodyParam code string nullable Code interne de la pièce. Exemple: FLT-01
     * @bodyParam name string required Nom de la pièce. Exemple: Filtre à huile
     * @bodyParam reference string nullable Référence fabricant. Exemple: FILT-123
     * @bodyParam brand string nullable Marque. Exemple: ACME
     * @bodyParam unit string nullable Unité. Exemple: pc
     * @bodyParam unit_price number nullable Prix unitaire. Exemple: 12.5
     * @bodyParam stock_quantity number nullable Quantité en stock. Exemple: 50
     * @bodyParam min_stock_alert number nullable Seuil d'alerte. Exemple: 10
     * @bodyParam warehouse_location string nullable Emplacement. Exemple: A1-Rack-3
     * @bodyParam supplier_uuid string nullable UUID du fournisseur (optionnel). Exemple: 8b7c6d5e-....
     * @bodyParam site_uuid string nullable UUID du site (optionnel). Exemple: 21c1d6ac-....
     * @bodyParam picture file nullable Image de la pièce (jpeg,png,jpg,gif, max:10MB).
     *
     * @response 201 {
     *   "message": "Pièce ajoutée",
     *   "data": {
     *     "id": 7,
     *     "uuid": "3d2c1b0a-....",
     *     "name": "Filtre à huile",
     *     "stock_quantity": 50
     *   }
     * }
     */
    public function store(StoreSparePartRequest $request) {
        $item = $this->spare_part_service->createSparePart($request->validated());
        return successResponse('Pièce ajoutée', new SparePartResource($item));
    }

    /**
     * Détail d'une pièce détachée
     *
     * Retourne les informations détaillées d'une pièce.
     *
     * @authenticated
     * @urlParam spare_part uuid required UUID de la pièce. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Détail pièce",
     *   "data": {
     *     "id": 7,
     *     "uuid": "3d2c1b0a-....",
     *     "code": "FLT-01",
     *     "name": "Filtre à huile",
     *     "reference": "FILT-123",
     *     "brand": "ACME",
     *     "unit_price": 12.5,
     *     "stock_quantity": 50,
     *     "min_stock_alert": 10
     *   }
     * }
     */
    public function show(SparePart $spare_part) {
        $item = $this->spare_part_service->findByUuid($spare_part->uuid);
        return successResponse('Détail pièce', new SparePartResource($item));
    }

    /**
     * Mettre à jour une pièce détachée
     *
     * Met à jour le stock, le prix, l'emplacement, etc.
     *
     * @authenticated
     * @urlParam spare_part uuid required UUID de la pièce. Exemple: 3d2c1b0a-....
     * @bodyParam code string nullable Code interne. Exemple: FLT-01
     * @bodyParam name string nullable Nom. Exemple: Filtre à huile
     * @bodyParam stock_quantity number nullable Quantité en stock. Exemple: 45
     * @bodyParam unit_price number nullable Prix unitaire. Exemple: 13.0
     *
     * @response 200 {
     *   "message": "Pièce mise à jour",
     *   "data": {
     *     "id": 7,
     *     "uuid": "3d2c1b0a-....",
     *     "stock_quantity": 45,
     *     "unit_price": 13.0
     *   }
     * }
     */
    public function update(UpdateSparePartRequest $request, SparePart $spare_part) {
        $item = $this->spare_part_service->updateSparePart($spare_part, $request->validated());
        return successResponse('Pièce mise à jour', new SparePartResource($item));
    }

    /**
     * Supprimer une pièce détachée
     *
     * Supprime la ressource (soft delete si ton modèle le supporte).
     *
     * @authenticated
     * @urlParam spare_part uuid required UUID de la pièce à supprimer. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Pièce supprimée"
     * }
     */
    public function destroy(SparePart $spare_part) {
        $this->spare_part_service->deleteSparePart($spare_part);
        return successResponse('Pièce supprimée');
    }
}
