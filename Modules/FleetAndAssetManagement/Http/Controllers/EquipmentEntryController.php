<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntry;
use Modules\FleetAndAssetManagement\Services\EquipmentEntryService;
use Modules\FleetAndAssetManagement\Transformers\EquipmentEntryResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreEquipmentEntryRequest;
use Modules\FleetAndAssetManagement\Http\Requests\RejectEquipmentEntryRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateEquipmentEntryRequest;
use Modules\FleetAndAssetManagement\Http\Requests\ValidateEquipmentEntryRequest;

/**
 * @group Entrées en stock des équipements
 *
 * APIs pour la gestion des bons d'entrée en stock
 */
class EquipmentEntryController extends Controller
{
    public function __construct(protected EquipmentEntryService $service) {}

    /**
     * Lister les bons d'entrée
     *
     * @queryParam status string Filtre par statut (draft, validated). Example: validated
     * @queryParam store_id int Filtre par magasin. Example: 1
     * @queryParam per_page int Nombre par page. Example: 20
     */
    public function index(Request $request)
    {
        $entries = $this->service->getAllEquipmentEntries($request);
        return successResponse('Liste des bons d\'entrée', $entries);
    }

    /**
     * Afficher un bon d'entrée
     * Ce point de terminaison permet de consulter un bon d'entrée.
     * @urlParam uuid string required UUID du bon d'entrée.
     * @authenticated
     *
     */
    public function show(EquipmentEntry $equipment_entry)
    {
        $entry = $this->service->findByUuid($equipment_entry->uuid);
        return successResponse('Détail du bon d\'entrée', new EquipmentEntryResource($entry));
    }

    /**
     * Créer un bon d'entrée
     * Ce point de terminaison permet de créer un bon d'entrée.
     * @bodyParam store_uuid string required UUID du magasin
     * @bodyParam entry_date date required Date d'entrée
     * @bodyParam reason string required Motif de l'entrée
     * @bodyParam status string required Statut du bon d'entrée.
     * @bodyParam lines array required Tableau d'items.
     * @bodyParam lines.*.equipment_uuid string required UUID du produit.
     * @bodyParam lines.*.quantity int required Quantité.
     * @bodyParam lines.*.batch_number string required N° de lot.
     * @bodyParam lines.*.expiry_date string required Date d'expiration.
     * @bodyParam lines.*.comment string required Commentaire.
     *
     * @authenticated
     *
     */
    public function store(StoreEquipmentEntryRequest $request)
    {
        $entry = $this->service->createEquipmentEntry($request->validated());
        return successResponse('Bon d\'entrée créé', new EquipmentEntryResource($entry));
    }

    /**
     * Mettre à jour un bon d'entrée (seulement en draft)
     */
    public function update(UpdateEquipmentEntryRequest $request, EquipmentEntry $equipment_entry)
    {
        $entry = $this->service->updateEquipmentEntry($equipment_entry, $request->validated());
        return successResponse('Bon d\'entrée mis à jour', new EquipmentEntryResource($entry));
    }

    /**
     * Valider un bon d'entrée
     *
     * Augmente le stock des équipements
     */
    public function validate(EquipmentEntry $equipment_entry, ValidateEquipmentEntryRequest $request)
    {
        $this->service->validateEquipmentEntry($equipment_entry, $request->validated());
        return successResponse('Bon d\'entrée validé', new EquipmentEntryResource($equipment_entry->fresh()));
    }

    /**
     * Rejeter un bon d'entrée
     * 
     */
    public function reject(EquipmentEntry $equipment_entry, RejectEquipmentEntryRequest $request)
    {
        $this->service->rejectEquipmentEntry($equipment_entry, $request->validated());
        return successResponse('Bon d\'entrée rejeté', new EquipmentEntryResource($equipment_entry->fresh()));
    }

    /**
     * Supprimer un bon d'entrée (seulement en draft)
     */
    public function destroy(EquipmentEntry $equipment_entry)
    {
        $this->service->deleteEquipmentEntry($equipment_entry);
        return successResponse('Bon d\'entrée supprimé');
    }
}

