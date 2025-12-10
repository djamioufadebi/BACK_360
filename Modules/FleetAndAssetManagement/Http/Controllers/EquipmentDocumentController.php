<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Services\EquipmentDocumentService;
use Modules\FleetAndAssetManagement\Transformers\EquipmentDocumentResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreEquipmentDocumentRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateEquipmentDocumentRequest;

/**
 * @group Gestion des documents d'équipement
 *
 * Permet de gérer les documents associés aux équipements : assurance, factures, manuels, etc.
 */
class EquipmentDocumentController extends Controller
{
    public function __construct(protected EquipmentDocumentService $equipment_document_service) {}

    /**
     * Liste des documents d'équipement
     *
     * Retourne la liste des documents associés aux équipements.
     *
     * @authenticated
     * @queryParam equipment_id integer nullable ID de l'équipement pour filtrer. Exemple: 12
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 25
     * @queryParam page integer nullable Numéro de page. Exemple: 1
     *
     * @response 200 {
     *   "message": "Liste des documents",
     *   "meta": { "current_page": 1, "per_page": 25, "total": 50 }
     * }
     */
    public function index(Request $request) {
        $list = $this->equipment_document_service->getAllEquipmentDocuments($request);
        return successResponse('Liste des documents', EquipmentDocumentResource::collection($list));
    }

    /**
     * Ajouter un document d'équipement
     *
     * Permet d'ajouter un document associé à un équipement.
     *
     * @authenticated
     * @bodyParam equipment_id integer required ID de l'équipement. Exemple: 12
     * @bodyParam document_type string required Type de document (assurance, facture, etc.). Exemple: insurance
     * @bodyParam title string nullable Titre du document. Exemple: Assurance 2025
     * @bodyParam file_path string nullable Chemin du fichier. Exemple: /path/to/file.pdf
     * @bodyParam file_name string nullable Nom du fichier. Exemple: assurance_12.pdf
     * @bodyParam expires_at string nullable Date d'expiration du document. Exemple: 2026-11-01
     * @bodyParam reminder_days_before integer nullable Nombre de jours avant expiration pour alerter. Exemple: 30
     *
     * @response 201 {
     *   "message": "Document ajouté",
     * }
     */
    public function store(StoreEquipmentDocumentRequest $request) {
        $item = $this->equipment_document_service->createEquipmentDocument($request->validated());
        return successResponse('Document ajouté', new EquipmentDocumentResource($item));
    }

    /**
     * Détail d'un document d'équipement
     *
     * Retourne les détails d'un document spécifique associé à un équipement.
     *
     * @authenticated
     * @urlParam equipment_document uuid required UUID du document. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Détail document",
     * }
     */
    public function show($equipment_document) {
        $item = $this->equipment_document_service->findByUuid($equipment_document);
        return successResponse('Détail document', new EquipmentDocumentResource($item));
    }

    /**
     * Mettre à jour un document d'équipement
     *
     * Permet de mettre à jour les informations d'un document d'équipement.
     *
     * @authenticated
     * @urlParam equipment_document uuid required UUID du document. Exemple: 3d2c1b0a-....
     * @bodyParam title string nullable Titre. Exemple: Nouvelle assurance 2026
     * @bodyParam expires_at string nullable Nouvelle date d'expiration. Exemple: 2027-11-01
     *
     * @response 200 {
     *   "message": "Document mis à jour",
     * }
     */
    public function update(UpdateEquipmentDocumentRequest $request, $equipment_document) {
        $item = $this->equipment_document_service->updateEquipmentDocument($equipment_document, $request->validated());
        return successResponse('Document mis à jour', new EquipmentDocumentResource($item));
    }

    /**
     * Supprimer un document d'équipement
     *
     * Permet de supprimer un document d'équipement.
     *
     * @authenticated
     * @urlParam equipment_document uuid required UUID du document. Exemple: 3d2c1b0a-....
     *
     * @response 200 {
     *   "message": "Document supprimé"
     * }
     */
    public function destroy($equipment_document) {
        $this->equipment_document_service->deleteEquipmentDocument($equipment_document);
        return successResponse('Document supprimé');
    }
}