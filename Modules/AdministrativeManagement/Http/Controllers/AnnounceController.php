<?php

namespace Modules\AdministrativeManagement\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\AnnounceService;
use Modules\AdministrativeManagement\Transformers\Announce\AnnounceResource;
use Modules\AdministrativeManagement\Http\Requests\Announce\StoreAnnounceRequest;
use Modules\AdministrativeManagement\Http\Requests\Announce\UpdateAnnounceRequest;


class AnnounceController extends Controller
{
    protected AnnounceService $service;

    public function __construct(AnnounceService $service)
    {
        $this->service = $service;
    }

    /**
     * @group Administration - Annonces
     *
     * Obtenir toutes les annonces
     *
     * Récupère la liste paginée des annonces avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam search string Recherche par titre. Exemple: Mise à jour
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des annonces",
     *   "data": {
     *     "data": [
     *       {
     *         "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *         "id": 1,
     *         "title": "Mise à jour système",
     *         "slug": "mise-a-jour-systeme",
     *         "content": "Mise à jour prévue à 14h",
     *         "priority": "high",
     *         "category": "IT",
     *         "visibility_scope": "internal",
     *         "target_departments": null,
     *         "published_by": 1,
     *         "publish_at": "2025-08-12T14:00:00Z",
     *         "expiration_date": "2025-08-15T00:00:00Z",
     *         "is_archived": false,
     *         "file_path": null,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *       }
     *     ],
     *     "links": {
     *       "first": "http://your-app.test/api/announces?page=1",
     *       "last": "http://your-app.test/api/announces?page=2",
     *       "prev": null,
     *       "next": "http://your-app.test/api/announces?page=2"
     *     },
     *     "meta": {
     *       "current_page": 1,
     *       "from": 1,
     *       "last_page": 2,
     *       "path": "http://your-app.test/api/announces",
     *       "per_page": 10,
     *       "to": 10,
     *       "total": 15
     *     }
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function index(Request $request)
    {
        $announces = $this->service->getAllAnnounces($request);
        return successResponse('Liste des annonces', AnnounceResource::collection($announces));
    }

    /**
     * @group Administration - Annonces
     *
     * Créer une annonce
     *
     * Crée une nouvelle annonce avec les données fournies, en validant les entrées via un FormRequest.
     * Le slug est généré automatiquement à partir du titre.
     *
     * @authenticated
     * @bodyParam title string required Le titre de l'annonce. Max 255 caractères. Exemple: Mise à jour système
     * @bodyParam content string required Le contenu de l'annonce. Exemple: Mise à jour prévue à 14h
     * @bodyParam priority string required Priorité. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam category string required Catégorie. Exemple: IT
     * @bodyParam visibility_scope string required Portée. Valeurs possibles: public, internal, department. Exemple: internal
     * @bodyParam target_departments json nullable Départements cibles. Exemple: ["IT", "HR"]
     * @bodyParam published_by int required L'ID de l'utilisateur publiant. Exemple: 1
     * @bodyParam publish_at timestamp required Date de publication. Exemple: 2025-08-12T14:00:00Z
     * @bodyParam expiration_date timestamp nullable Date d'expiration. Exemple: 2025-08-15T00:00:00Z
     * @bodyParam is_archived boolean nullable Statut archivé. Par défaut: false. Exemple: false
     * @bodyParam file_path string nullable Chemin du fichier joint. Exemple: /uploads/file.pdf
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Annonce créée avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Mise à jour système",
     *     "slug": "mise-a-jour-systeme",
     *     "content": "Mise à jour prévue à 14h",
     *     "priority": "high",
     *     "category": "IT",
     *     "visibility_scope": "internal",
     *     "target_departments": null,
     *     "published_by": 1,
     *     "publish_at": "2025-08-12T14:00:00Z",
     *     "expiration_date": "2025-08-15T00:00:00Z",
     *     "is_archived": false,
     *     "file_path": null,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:00:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "title": ["Le champ titre est requis."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreAnnounceRequest $request)
    {
        try {
            $announce = $this->service->createAnnounce($request->validated());
            Log::info('Annonce créée avec succès');
            return createdResponse('Annonce créée avec succès', new AnnounceResource($announce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Annonces
     *
     * Afficher une annonce
     *
     * Récupère les détails d'une annonce spécifique par son slug.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Détails de l'annonce",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Mise à jour système",
     *     "slug": "mise-a-jour-systeme",
     *     "content": "Mise à jour prévue à 14h",
     *     "priority": "high",
     *     "category": "IT",
     *     "visibility_scope": "internal",
     *     "target_departments": null,
     *     "published_by": 1,
     *     "publish_at": "2025-08-12T14:00:00Z",
     *     "expiration_date": "2025-08-15T00:00:00Z",
     *     "is_archived": false,
     *     "file_path": null,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:00:00Z"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Annonce non trouvée."
     * }
     */
    public function show($uuid)
    {
        $announce = $this->service->findAnnounceByUuid($uuid);
        return successResponse('Détails de l\'annonce', new AnnounceResource($announce));
    }

    /**
     * @group Administration - Annonces
     *
     * Mettre à jour une annonce
     *
     * Met à jour les informations d'une annonce existante par son slug.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     * @bodyParam title string nullable Le nouveau titre. Max 255 caractères. Exemple: Mise à jour système v2
     * @bodyParam content string nullable Le nouveau contenu. Exemple: Mise à jour reportée à 15h
     * @bodyParam priority string nullable Nouvelle priorité. Valeurs possibles: low, medium, high. Exemple: medium
     * @bodyParam category string nullable Nouvelle catégorie. Exemple: IT
     * @bodyParam visibility_scope string nullable Nouvelle portée. Valeurs possibles: public, internal, department. Exemple: department
     * @bodyParam target_departments json nullable Nouveaux départements cibles. Exemple: ["IT", "HR"]
     * @bodyParam published_by int nullable L'ID de l'utilisateur publiant. Exemple: 1
     * @bodyParam publish_at timestamp nullable Nouvelle date de publication. Exemple: 2025-08-12T15:00:00Z
     * @bodyParam expiration_date timestamp nullable Nouvelle date d'expiration. Exemple: 2025-08-16T00:00:00Z
     * @bodyParam is_archived boolean nullable Statut archivé. Exemple: true
     * @bodyParam file_path string nullable Nouveau chemin du fichier. Exemple: /uploads/file2.pdf
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Annonce mise à jour avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Mise à jour système v2",
     *     "slug": "mise-a-jour-systeme-v2",
     *     "content": "Mise à jour reportée à 15h",
     *     "priority": "medium",
     *     "category": "IT",
     *     "visibility_scope": "department",
     *     "target_departments": ["IT", "HR"],
     *     "published_by": 1,
     *     "publish_at": "2025-08-12T15:00:00Z",
     *     "expiration_date": "2025-08-16T00:00:00Z",
     *     "is_archived": true,
     *     "file_path": "/uploads/file2.pdf",
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:05:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "title": ["Le champ titre doit être une chaîne de caractères."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function update(UpdateAnnounceRequest $request, $uuid)
    {
        try {
            $updatedAnnounce = $this->service->updateAnnounce($uuid, $request->validated());
            return successResponse('Annonce mise à jour avec succès', new AnnounceResource($updatedAnnounce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Annonces
     *
     * Supprimer une annonce
     *
     * Supprime une annonce spécifique par son slug.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Annonce supprimée avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Annonce non trouvée."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function destroy($uuid)
    {
        try {
            $this->service->deleteAnnounce($uuid);
            return successResponse('Annonce supprimée avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Annonce non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }



    /**
     * @group Administration - Annonces
     *
     * Publier une annonce
     *
     * Publie une annonce en définissant la date de publication à maintenant.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Annonce publiée avec succès",
     *   "data": {
     *     "slug": "mise-a-jour-systeme",
     *     "publish_at": "2025-08-12T15:20:00Z"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Annonce non trouvée."
     * }
     */
    public function publish($uuid)
    {
        try {
            $announce = $this->service->publishAnnounce($uuid);
            return successResponse('Annonce publiée avec succès', new AnnounceResource($announce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la publication de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Annonce non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Annonces
     *
     * Désactiver une annonce
     *
     * Désactive une annonce en mettant is_active à false.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Annonce désactivée avec succès",
     *   "data": {
     *     "slug": "mise-a-jour-systeme",
     *     "is_active": false
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Annonce non trouvée."
     * }
     */
    public function disable($uuid)
    {
        try {
            $announce = $this->service->disableAnnounce($uuid);
            return successResponse('Annonce désactivée avec succès', new AnnounceResource($announce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la désactivation de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Annonce non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }

    public function enable($uuid)
    {
        try {
            $announce = $this->service->enableAnnounce($uuid);
            return successResponse('Annonce activée avec succès', new AnnounceResource($announce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'activation de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Annonce non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Annonces
     *
     * Archiver une annonce
     *
     * Archive une annonce en mettant is_archived à true.
     *
     * @authenticated
     * @urlParam slug string required Le slug de l'annonce. Exemple: mise-a-jour-systeme
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Annonce archivée avec succès",
     *   "data": {
     *     "slug": "mise-a-jour-systeme",
     *     "is_archived": true
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Annonce non trouvée."
     * }
     */
    public function archive($uuid)
    {
        try {
            $announce = $this->service->archiveAnnounce($uuid);
            return successResponse('Annonce archivée avec succès', new AnnounceResource($announce));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'archivage de l\'annonce: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Annonce non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }


}
