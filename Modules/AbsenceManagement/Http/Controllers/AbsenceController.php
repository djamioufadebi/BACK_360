<?php

namespace Modules\AbsenceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\AbsenceManagement\Services\AbsenceService;
use Modules\AbsenceManagement\Transformers\AbsenceResource;
use Modules\AbsenceManagement\Http\Requests\StoreAbsenceRequest;
use Modules\AbsenceManagement\Http\Requests\RejectAbsenceRequest;
use Modules\AbsenceManagement\Http\Requests\UpdateAbsenceRequest;

/**
 * @group HR Management - Absences
 * @subgroup Absence Requests
 */
class AbsenceController extends Controller
{
    public function __construct(protected AbsenceService $absence_service) {}

    /**
     * Liste globale (RH)
     * @authenticated
     * @queryParam search string Recherche par titre. Exemple: Mise à jour
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     */
    public function index(Request $request)
    {
        return successResponse('Absences ', $this->absence_service->getAll($request));
    }

    /**
     * Mes absences
     * @authenticated
     * @queryParam search string Recherche par titre. Exemple: Mise à jour
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     */
    public function my(Request $request)
    {
        return successResponse('Mes absences', $this->absence_service->getMy($request));
    }

    /**
     * Absences de mon équipe (manager)
     * @authenticated
     * @queryParam search string Recherche par titre. Exemple: Mise à jour
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     */
    public function team(Request $request)
    {
        return successResponse('Équipe', $this->absence_service->getTeam($request));
    }

    /**
     * Créer une demande
     * @authenticated
     */
    public function store(StoreAbsenceRequest $request)
    {
        $row = $this->absence_service->create($request->validated());
        return createdResponse('Demande créée', new AbsenceResource($row));
    }

    /**
     * Détail
     * @authenticated
     * @param Absence $absence
     * @return AbsenceResource
     */
    public function show(Absence $absence)
    {
        return successResponse('Absence', new AbsenceResource($absence->loadMissing(['employee','type','attachments'])));
    }

    /**
     * Mettre à jour (avant approbation)
     * @authenticated
     * @param Absence $absence
     * @param UpdateAbsenceRequest $request
     * @return AbsenceResource
     */
    public function update(Absence $absence, UpdateAbsenceRequest $request)
    {
        $row = $this->absence_service->update($absence, $request->validated());
        return successResponse('Demande mise à jour', new AbsenceResource($row));
    }

    /**
     * Annuler (demandeur)
     * @authenticated
     * @param Absence $absence
     * @return AbsenceResource
     */
    public function cancel(Absence $absence)
    {
        $row = $this->absence_service->cancel($absence);
        return successResponse('Demande annulée', new AbsenceResource($row));
    }

    /**
     * Approbation manager
     * @authenticated
     * @param Absence $absence
     * @return AbsenceResource
     */
    public function approveManager(Absence $absence)
    {
        $row = $this->absence_service->approveByManager($absence);
        return successResponse('Approuvée par manager', new AbsenceResource($row));
    }

    /**
     * Approbation RH (finale)
     * @authenticated
     * @param Absence $absence
     * @return AbsenceResource
     */
    public function approveHr(Absence $absence)
    {
        $row = $this->absence_service->approveByHr($absence);
        return successResponse('Approuvée par RH', new AbsenceResource($row));
    }

    /**
     * Rejet de la demande d'absence
     * @authenticated
     * @param Absence $absence
     * @param RejectAbsenceRequest $request
     * @return AbsenceResource
     */
    public function reject(RejectAbsenceRequest $request, Absence $absence)
    {
        $row = $this->absence_service->reject($absence, $request->validated()['reason']);
        return successResponse('Rejetée', new AbsenceResource($row));
    }
}
