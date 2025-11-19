<?php

namespace Modules\AbsenceManagement\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\AbsenceManagement\Services\AbsenceService;
use Modules\AbsenceManagement\Services\HolidayService;
use Modules\AbsenceManagement\Transformers\AbsenceResource;
use Modules\AbsenceManagement\Transformers\AbsenceListResource;
use Modules\AbsenceManagement\Http\Requests\StoreAbsenceRequest;
use Modules\AbsenceManagement\Http\Requests\RejectAbsenceRequest;
use Modules\AbsenceManagement\Http\Requests\UpdateAbsenceRequest;
use Modules\AbsenceManagement\Http\Requests\CalculateDatesRequest;
use Modules\AbsenceManagement\Http\Requests\AbsenceCalendarRequest;
use Modules\AbsenceManagement\Services\BusinessDayCalculatorService;
use Modules\AbsenceManagement\Repositories\Eloquent\AbsenceTypeRepository;

/**
 * @group HR Management - Absences
 * @subgroup Absence Requests
 * Gestion des demandes d'absence.
 *
 * Toutes les routes utilisent le binding par UUID :
 * - Paramètre {absence} = Absence::where('uuid', $uuid)
 */
class AbsenceController extends Controller
{

    public function __construct(protected AbsenceService $absence_service, protected AbsenceTypeRepository $type_repository) {}

    /**
     * Liste globale (RH)
     * @authenticated
     * @queryParam search string Recherche multi-champs. Exemple: congé
     * @queryParam per_page int Nombre par page (défaut: 15). Exemple: 20
     * @queryParam sort_by string Champ de tri (ex: start_date, created_at). Exemple: start_date
     * @queryParam sort_order string Ordre (asc|desc, défaut: desc). Exemple: asc
     * @queryParam status string Filtre par statut (draft|pending|approved_manager|approved_hr|rejected|canceled). Exemple: pending
     * @queryParam employee_uuid string Filtre par employé (UUID). Exemple: 7a5c1b1e-1f25-4d2a-9c76-1b2c3d4e5f6a
     * @queryParam type_uuid string Filtre par type (UUID). Exemple: 0bba78f7-d0e9-4616-bceb-e073f78d2ab7
     * @response 200 {"success":true,"message":"Liste des absences","data":[{...}]}
     */
    public function index(Request $request)
    {
        $rows = $this->absence_service->getAll($request);
        return successResponse('Liste des absences', AbsenceListResource::collection($rows));
    }

    /**
     * Mes demandes d’absence
     * @authenticated
     * @queryParam search string Recherche multi-champs. Exemple: congé
     * @queryParam per_page int Nombre par page (défaut: 15). Exemple: 20
     * @queryParam sort_by string Champ de tri (ex: start_date, created_at). Exemple: created_at
     * @queryParam sort_order string Ordre (asc|desc, défaut: desc). Exemple: desc
     * @response 200 {"success":true,"message":"Liste de mes demandes d'absence","data":[{...}]}
     */
    public function myRequests(Request $request)
    {
        $rows = $this->absence_service->getMyRequests($request);
        return successResponse('Liste de mes demandes d\'absence', AbsenceListResource::collection($rows));
    }


    /**
     * Mes absences (validées et en cours)
     * @authenticated
     * @queryParam search string Recherche multi-champs. Exemple: congé
     * @queryParam per_page int Nombre par page (défaut: 15). Exemple: 20
     * @queryParam sort_by string Champ de tri (ex: start_date, created_at). Exemple: created_at
     * @queryParam sort_order string Ordre (asc|desc, défaut: desc). Exemple: desc
     * @response 200 {"success":true,"message":"Liste de mes absences","data":[{...}]}
     */
    public function myAbsences(Request $request)
    {
        $rows = $this->absence_service->getMyAbsences($request);
        return successResponse('Liste de mes absences', AbsenceListResource::collection($rows));
    }

    /**
     * Absences de mon équipe (Manager)
     * @authenticated
     * @queryParam search string Recherche multi-champs. Exemple: congé
     * @queryParam per_page int Nombre par page (défaut: 15). Exemple: 20
     * @queryParam sort_by string Champ de tri (ex: start_date, created_at). Exemple: created_at
     * @queryParam sort_order string Ordre (asc|desc, défaut: desc). Exemple: desc
     * @response 200 {"success":true,"message":"Liste des absences de mon équipe","data":[{...}]}
     */
    public function teamAbsences(Request $request)
    {
        $rows = $this->absence_service->getTeamAbsences($request);
        return successResponse('Liste des absences de mon équipe', AbsenceListResource::collection($rows));
    }

    /**
     * Créer une demande d’absence
     * @authenticated
     * @bodyParam absence_type_uuid string required UUID du type d’absence. Exemple: 329ae684-5e58-4913-bbff-d2bfc30b37ba
     * @bodyParam employee_uuid string nullable UUID de l’employé (si admin/RH crée pour un autre). Exemple: 7a5c1b1e-1f25-4d2a-9c76-1b2c3d4e5f6a
     * @bodyParam start_date date required_without:periods Date début (YYYY-MM-DD). Exemple: 2025-11-10
     * @bodyParam end_date date required_without:periods Date fin (>= start_date). Exemple: 2025-11-15
     * @bodyParam periods array nullable Fractionnement (si autorisé). Exemple: [{"start":"2025-11-10","end":"2025-11-11"},{"start":"2025-11-14","end":"2025-11-15"}]
     * @bodyParam reason string nullable Motif. Exemple: Déplacement familial
     * @bodyParam comment string nullable Commentaire interne. Exemple: Remplaçant prévu
     * @bodyParam contact_phone string nullable Téléphone pendant l’absence. Exemple: +22960000000
     * @bodyParam destination string nullable Ville/pays pendant l’absence. Exemple: Parakou
     * @bodyParam address_during_absence string nullable Adresse pendant l’absence. Exemple: Quartier X, Rue Y
     * @bodyParam attachments file[] nullable Pièces jointes (pdf,jpg,jpeg,png,doc,docx ; max 10MB chacune)
     * @response 201 {"success":true,"message":"Demande créée","data":{...}}
     * @response 422 {"success":false,"message":"Erreur de validation","errorsList":{...}}
     */
    public function store(StoreAbsenceRequest $request)
    {
        $row = $this->absence_service->createAbsence($request->validated());
        return createdResponse('Demande d\'absence créée', new AbsenceResource($row->loadMissing(['employee', 'type', 'attachments', 'manager', 'hr'])));
    }

    /**
     * Détail d’une demande
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Détail de l'absence","data":{...}}
     * @response 404 {"success":false,"message":"Demande non trouvée."}
     */
    public function show(Absence $absence)
    {
        $absence->loadMissing(['employee', 'type', 'attachments', 'manager', 'hr', 'replacement']);
        return successResponse(
            'Détail de l\'absence',
            new AbsenceResource($absence)
        );
    }

    /**
     * Mettre à jour une demande (avant approbation)
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @bodyParam absence_type_uuid string nullable UUID type d’absence. Exemple: 329ae684-5e58-4913-bbff-d2bfc30b37ba
     * @bodyParam start_date date nullable Date début (YYYY-MM-DD). Exemple: 2025-11-12
     * @bodyParam end_date date nullable Date fin (>= start_date). Exemple: 2025-11-16
     * @bodyParam periods array nullable Fractionnement. Exemple: [{"start":"2025-11-12","end":"2025-11-13"}]
     * @bodyParam reason string nullable Motif. Exemple: Ajustement
     * @bodyParam comment string nullable Commentaire interne. Exemple: Décalage planning
     * @bodyParam contact_phone string nullable Téléphone. Exemple: +22961111111
     * @bodyParam destination string nullable Lieu. Exemple: Abomey-Calavi
     * @bodyParam address_during_absence string nullable Adresse. Exemple: Zogbo
     * @bodyParam attachments file[] nullable PJ (pdf/jpg/png/doc/docx ; 10MB)
     * @response 200 {"success":true,"message":"Demande d'absence mise à jour","data":{...}}
     * @response 409 {"success":false,"message":"Statut non modifiable."}
     */
    public function update(Absence $absence, UpdateAbsenceRequest $request)
    {
        $row = $this->absence_service->updateAbsence($absence, $request->validated());
        return successResponse('Demande d\'absence mise à jour', new AbsenceResource($row));
    }

    /**
     * Annuler une demande (demandeur)
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Demande annulée","data":{...}}
     * @response 409 {"success":false,"message":"Impossible d’annuler ce statut."}
     */
    public function cancel(Absence $absence)
    {
        $row = $this->absence_service->cancelAbsence($absence);
        return successResponse('Demande d\'absence annulée', new AbsenceResource($row));
    }

    /**
     * Approbation Manager
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Approuvée par manager","data":{...}}
     * @response 403 {"success":false,"message":"Action non autorisée."}
     * @response 409 {"success":false,"message":"Transition de statut invalide."}
     */
    public function approveManager(Absence $absence)
    {
        $row = $this->absence_service->approveByManager($absence);
        return successResponse('Demande d\'absence approuvée par manager', new AbsenceResource($row));
    }

    /**
     * Approbation RH (finale)
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Approuvée par RH","data":{...}}
     * @response 403 {"success":false,"message":"Action non autorisée."}
     * @response 409 {"success":false,"message":"Transition de statut invalide."}
     */
    public function approveHr(Absence $absence)
    {
        $row = $this->absence_service->approveByHr($absence);
        return successResponse('Demande d\'absence approuvée par RH', new AbsenceResource($row));
    }

    /**
     * Rejeter une demande
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @bodyParam reason string required Raison du rejet. Exemple: Solde insuffisant
     * @response 200 {"success":true,"message":"Rejetée","data":{...}}
     * @response 422 {"success":false,"message":"Erreur de validation"}
     * @response 409 {"success":false,"message":"Transition de statut invalide."}
     */
    public function reject(RejectAbsenceRequest $request, Absence $absence)
    {
        $absence = $this->absence_service->rejectAbsence($absence, $request->validated());
        return successResponse('Demande d\'absence rejetée', new AbsenceResource($absence));
    }

    /**
     * Supprimer une demande d’absence
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Demande supprimée"}
     * @response 404 {"success":false,"message":"Demande non trouvée."}
     */
    public function destroy(Absence $absence)
    {
        $this->absence_service->deleteAbsence($absence);
        return successResponse('Demande supprimée');
    }

    /**
     *Soumettre une demande d’absence
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Demande soumise","data":{"..."}}
     * @response 409 {"success":false,"message":"Transition de statut invalide."}
     */
    public function submit(Absence $absence)
    {
        $row = $this->absence_service->submitAbsence($absence);
        return successResponse('Demande d\'absence soumise', new AbsenceResource($row));
    }


    /**
     * Calculer les dates fin et retour
     * @authenticated
     * @bodyParam start_date date required Date début (YYYY-MM-DD). Exemple: 2025-11-10
     * @bodyParam requested_days integer required Nombre de jours souhaités. Exemple: 5
     * @bodyParam absence_type_uuid string required UUID du type d’absence. Exemple: 329ae684-5e58-4913-bbff-d2bfc30b37ba
     * @response 200 {"success":true,"message":"Dates calculées","data":{"end_date":"2025-11-15","return_date":"2025-11-20"}}
     * @response 422 {"success":false,"message":"Erreur de validation"}
     */
    public function calculateDates(CalculateDatesRequest $request, BusinessDayCalculatorService $calculator)
    {
        $type = $this->type_repository->findByid($request->absence_type_id);
        $startDate = Carbon::parse($request->start_date);
        $requestedDays = (int) $request->requested_days;
        $result = $calculator->calculateDates($startDate, $requestedDays, $type);
        return successResponse('Dates calculées', $result);
    }


    /**
     * Absences pour le calendrier partagé de l'entreprise
     * @authenticated
     * @queryParam start date required Date de début de la vue (format YYYY-MM-DD)
     * @queryParam end date required Date de fin de la vue (format YYYY-MM-DD)
     * @queryParam department_uuid string optional Filtrer par département
     * @queryParam absence_type_uuid string optional Filtrer par type d'absence
     * @response 200 [{ "id": "abs-123", "title": "Congé annuel - Jean Dupont", "start": "2025-11-20", "end": "2025-12-05", "color": "#3b82f6", "extendedProps": { ... } }]
     */
    public function calendar()
    {
        $events = $this->absence_service->getCalendarEventsForCompany();
        return successResponse('Absences pour le calendrier partagé de l\'entreprise', $events);
    }


    


    /**
     * Activer une absence (rendre actif)
     * @authenticated
     * @urlParam absence string required UUID de la demande. Exemple: f5363d0a-f9e6-4a8d-acc5-f87dc1b4f101
     * @response 200 {"success":true,"message":"Absence activée","data":{"..."}}
     * @response 409 {"success":false,"message":"Transition de statut invalide."}
     */
    public function activate(Absence $absence)
    {
        $row = $this->absence_service->activateAbsence($absence);
        return successResponse('Absence activée', new AbsenceResource($row));
    }


}
