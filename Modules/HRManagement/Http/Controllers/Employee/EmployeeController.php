<?php

namespace Modules\HRManagement\Http\Controllers\Employee;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\HRManagement\Services\EmployeeService;
use Modules\AccessManagement\Transformers\UserResource;

use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Http\Requests\Employee\StoreEmployeeRequest;
use Modules\HRManagement\Http\Requests\Employee\UpdateEmployeeRequest;

class EmployeeController extends Controller
{
    protected EmployeeService $employee_service;

    public function __construct(EmployeeService $employee_service)
    {
        $this->employee_service = $employee_service;
    }

    /**
     * @group Administration - Employés
     * @subgroup Gestion des employés
     *
     * Afficher la liste des employés
     *
     * Récupère la liste paginée des employés avec une recherche optionnelle.
     *
     * @authenticated
     * @queryParam search string Recherche par nom, prénom ou matricule. Exemple: John
     * @queryParam per_page int Nombre d'éléments par page. Exemple: 10
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des employés.",
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *         "last_name": "Doe",
     *         "first_name": "John",
     *         "phone": "+1234567890",
     *         "matricule": "EMP001"
     *       }
     *     ],
     *     "links": {...},
     *     "meta": {...}
     *   }
     * }
     */
    public function index(Request $request)
    {
        $employees = $this->employee_service->getAllEmployees($request);
        return successResponse('Liste des employés.', EmployeeResource::collection($employees));
    }

    /**
    * @group Administration - Employés
    * @subgroup Gestion des employés
    *
    * Créer un employé
    *
    * Crée un nouvel employé avec les données fournies. Si system_access est true, un utilisateur associé est créé.
    *
    * @authenticated
    * @bodyParam last_name string required Le nom de l'employé. Exemple: Doe
    * @bodyParam first_name string required Le prénom de l'employé. Exemple: John
    * @bodyParam phone string required Le numéro de téléphone. Exemple: +1234567890
    * @bodyParam birthday date nullable La date de naissance. Exemple: 1990-01-01
    * @bodyParam email string required L'email de l'employé. Exemple: john.doe@inov360.com
    * @bodyParam department_uuid string required L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440001
    * @bodyParam matricule string required Le matricule unique. Exemple: EMP001
    * @bodyParam cnss_number string required Le numéro CNSS. Exemple: CNSS123456
    * @bodyParam ifu string required Le numéro IFU. Exemple: IFU789012
    * @bodyParam marital_status string nullable Statut marital (single, married, divorced, widowed). Exemple: single
    * @bodyParam sex string nullable Sexe (M, F). Exemple: M
    * @bodyParam address string nullable Adresse. Exemple: 123 Rue Example
    * @bodyParam seniority date nullable Date d'ancienneté. Exemple: 2020-01-01
    * @bodyParam picture_path string nullable Chemin de la photo. Exemple: /storage/photos/john.jpg
    * @bodyParam nationality string nullable Nationalité. Exemple: French
    * @bodyParam contact_person string nullable Personne à contacter. Exemple: Jane Doe
    * @bodyParam active boolean required Statut actif. Exemple: true
    * @bodyParam system_access boolean required Accès système (0 pour non, 1 pour oui). Exemple: true
    *
    * @response 201 {
    *   "success": true,
    *   "message": "Employé créé avec succès.",
    *   "data": {
    *     "id": 1,
    *     "uuid": "550e8400-e29b-41d4-a716-446655440001",
    *     "last_name": "Doe",
    *     "first_name": "John",
    *     "phone": "+1234567890",
    *     "matricule": "EMP001",
    *     "user": {
    *       "uuid": "550e8400-e29b-41d4-a716-446655440002",
    *       "last_name": "Doe",
    *       "first_name": "John",
    *       "email": "john.doe@inov360.com",
    *       "temp_pwd": "X7k9pLm2"
    *     }
    *   }
    * }
    * @response 422 {
    *   "success": false,
    *   "message": "Les données fournies ne sont pas valides."
    * }
    */
    public function store(StoreEmployeeRequest $employee_request)
    {

        try {
            $employee = $this->employee_service->storeEmployee($employee_request->validated());
            Log::info('Employé créé avec succès');

            $responseData = new EmployeeResource($employee);
            if ($employee->system_access && $employee->user) {
                $responseData->additional(['user' => new UserResource($employee->user)]);
            }

            return createdResponse('Employé créé avec succès.', $responseData);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création de l\'employé: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Employés
     * @subgroup Gestion des employés
     *
     * Afficher un employé
     *
     * Récupère les détails d'un employé spécifique par son UUID.
     *
     * @authenticated
     * @urlParam employee string required L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Employé trouvé.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *     "last_name": "Doe",
     *     "first_name": "John",
     *     "phone": "+1234567890",
     *     "matricule": "EMP001"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Employé non trouvé."
     * }
     */
    public function show(Employee $employee)
    {
        return successResponse('Employé trouvé.', new EmployeeResource($employee));
    }

    /**
     * @group Administration - Employés
     * @subgroup Gestion des employés
     *
     * Afficher les données pour l'édition d'un employé
     *
     * Récupère les données d'un employé pour l'édition.
     *
     * @authenticated
     * @urlParam employee string required L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Données de l'employé pour édition.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *     "last_name": "Doe",
     *     "first_name": "John",
     *     "phone": "+1234567890",
     *     "matricule": "EMP001"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Employé non trouvé."
     * }
     */
    public function edit(Employee $employee)
    {
        return successResponse('Données de l\'employé pour édition.', new EmployeeResource($employee));
    }

    /**
    * @group Administration - Employés
    * @subgroup Gestion des employés
    *
    * Mettre à jour un employé
    *
    * Met à jour les informations d'un employé existant. Si system_access passe de 0 à 1, un utilisateur est créé ; de 1 à 0, l'utilisateur est supprimé.
    *
    * @authenticated
    * @urlParam employee string required L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001
    * @bodyParam last_name string nullable Le nouveau nom. Exemple: DoeUpdated
    * @bodyParam first_name string nullable Le nouveau prénom. Exemple: JohnUpdated
    * @bodyParam phone string nullable Le nouveau numéro de téléphone. Exemple: +0987654321
    * @bodyParam birthday date nullable La nouvelle date de naissance. Exemple: 1990-01-01
    * @bodyParam email string nullable Le nouvel email. Exemple: john.doe.updated@inov360.com
    * @bodyParam department_id int nullable L'ID du nouveau département. Exemple: 1
    * @bodyParam matricule string nullable Le nouveau matricule. Exemple: EMP001Updated
    * @bodyParam cnss_number string nullable Le nouveau numéro CNSS. Exemple: CNSS123456Updated
    * @bodyParam ifu string nullable Le nouveau numéro IFU. Exemple: IFU789012Updated
    * @bodyParam marital_status string nullable Statut marital (single, married, divorced, widowed). Exemple: married
    * @bodyParam sex string nullable Sexe (M, F). Exemple: M
    * @bodyParam address string nullable Nouvelle adresse. Exemple: 124 Rue Example
    * @bodyParam seniority date nullable Nouvelle date d'ancienneté. Exemple: 2021-01-01
    * @bodyParam picture_path string nullable Nouveau chemin de la photo. Exemple: /storage/photos/john_updated.jpg
    * @bodyParam nationality string nullable Nouvelle nationalité. Exemple: French
    * @bodyParam contact_person string nullable Nouvelle personne à contacter. Exemple: Jane Doe Updated
    * @bodyParam active boolean nullable Nouveau statut actif. Exemple: true
    * @bodyParam system_access boolean nullable Nouvel accès système (0 pour non, 1 pour oui). Exemple: false
    *
    * @response 200 {
    *   "success": true,
    *   "message": "Employé mis à jour avec succès.",
    *   "data": {
    *     "id": 1,
    *     "uuid": "550e8400-e29b-41d4-a716-446655440001",
    *     "last_name": "DoeUpdated",
    *     "first_name": "JohnUpdated",
    *     "phone": "+0987654321",
    *     "matricule": "EMP001Updated",
    *     "user": {
    *       "uuid": "550e8400-e29b-41d4-a716-446655440002",
    *       "last_name": "DoeUpdated",
    *       "first_name": "JohnUpdated",
    *       "email": "john.doe.updated@inov360.com",
    *       "temp_pwd": "X7k9pLm2"
    *     }
    *   }
    * }
    * @response 422 {
    *   "success": false,
    *   "message": "Les données fournies ne sont pas valides."
    * }
    */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            $updatedEmployee = $this->employee_service->updateEmployee($employee->uuid, $request->validated());
            $responseData = new EmployeeResource($updatedEmployee);
            if ($updatedEmployee->system_access && $updatedEmployee->user) {
                $responseData->additional(['user' => new UserResource($updatedEmployee->user)]);
            }
            return successResponse('Employé mis à jour avec succès.', $responseData);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour de l\'employé: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Employés
     * @subgroup Gestion des employés
     *
     * Supprimer un employé
     *
     * Supprime un employé spécifique par son UUID.
     *
     * @authenticated
     * @urlParam employee string required L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Employé supprimé avec succès."
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Employé non trouvé."
     * }
     */
    public function destroy(Employee $employee)
    {
        try {
            $this->employee_service->deleteEmployee($employee->uuid);
            return successResponse('Employé supprimé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de l\'employé: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Employé non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

}
