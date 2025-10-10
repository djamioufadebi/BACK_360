<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Services\SectionService;
use Modules\TaskManagement\Transformers\SectionResource;
use Modules\TaskManagement\Http\Requests\StoreSectionRequest;
use Modules\TaskManagement\Http\Requests\UpdateSectionRequest;

class SectionController extends Controller
{
    
    public function __construct(
        private SectionService $sectionService
    ) {}

    /**
     * @group Administration - Sections
     *
     * Obtenir toutes les sections
     *
     * Récupère la liste paginée des sections avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam parent_uuid le uuid du dossier parent. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @queryParam department_uuid le uuid du département. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": [
     *         {"id": 1, "name": "Dossier test", ...},
     *         ...
     *     ]
     * }
     */
    public function index(TaskPlanning $planning, Request $request)
    {
        $sections = $this->sectionService->getAllSection($planning, $request);
        return successResponse('Liste des sections', SectionResource::collection($sections));
    }

    /**
     * @group Administration - Sections
     *
     * Créer une section
     *
     * Crée une section avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la section. Example: Section test
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(TaskPlanning $planning, StoreSectionRequest $request )
    {
        $section = $this->sectionService->createSection($planning, $request->validated());
        return createdResponse('Section créée avec succès', new SectionResource($section));
    }

    /**
     * @group Administration - Sections
     *
     * Obtenir une section
     *
     * Récupère une section par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la section. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show( TaskPlanning $planning, Section $section)
    {
        $section = $this->sectionService->getSectionById($planning, $section->id);
        return successResponse('Section récupérée avec succès', new SectionResource($section));
    }
    /**
     * @group Administration - Sections
     *
     *
     * Met à jour une section par son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la section. Example: Section test
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(TaskPlanning $planning, Section $section, UpdateSectionRequest $request)
    {
        $section = $this->sectionService->updateSection($planning, $section, $request->validated());
        return successResponse('Section mise à jour avec succès', new SectionResource($section));
    }

    /**
     * @group Administration - Sections
     *
     * Supprimer une section
     *
     * Supprime une section par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la section. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(TaskPlanning $planning, Section $section)
    {
        $this->sectionService->deleteSection( $planning, $section);
        return successResponse('Section supprimée avec succès');
    }
}
