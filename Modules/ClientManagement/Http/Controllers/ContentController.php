<?php

namespace Modules\ClientManagement\Http\Controllers;

use App\Exceptions\BusinessRuleException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Content;
use Modules\ClientManagement\Http\Requests\ContentRequest;
use Modules\ClientManagement\Services\ContentService;
use Modules\ClientManagement\Transformers\ContentResource;

/**
 * @group Gestion des Contenus
 *
 * Ces points de terminaisons permettent de gérer les Contenus avec les clients.
 */
class ContentController extends Controller
{
    /**
     * Obtenir tous les contenus
     *
     * Ce point de terminaison permet d'accéder à la liste des contenus.
     *
     * @authenticated
     */
    public function __construct(
        protected ContentService $content_service
    ) {}

    public function index(Request $request)
    {
        $contents = $this->content_service->getAll($request);
        return successResponse('Liste des contenus', ContentResource::collection($contents));
    }

    /**
     * Créer un contenu
     *
     * Ce point de terminaison permet de créer un contenu de type **FAQ** ou **NEWS**.
     *
     * @authenticated
     *
     * @bodyParam type string required Type de contenu. Doit être "FAQ" ou "NEWS". Example: FAQ
     * @bodyParam title string Titre de la news. Obligatoire si type = NEWS. Example: "Lancement du nouveau portail"
     * @bodyParam question string Question de la FAQ. Obligatoire si type = FAQ. Example: "Comment suivre mon courrier ?"
     * @bodyParam answer string Réponse de la FAQ. Obligatoire si type = FAQ. Example: "Connectez-vous à l'application."
     * @bodyParam content string Contenu principal pour une news. Obligatoire si type = NEWS. Example: "Notre nouveau portail est en ligne..."
     * @bodyParam summary string Résumé facultatif. Example: "Suivi simplifié des courriers"
     * @bodyParam tags array Liste de mots-clés. Example: ["courrier","suivi"]
     * @bodyParam status string required Statut du contenu. Doit être "DRAFT", "PUBLISHED" ou "ARCHIVED". Example: PUBLISHED
     * @bodyParam views_count integer Nombre de vues. Example: 0
     * @bodyParam image_path file Image (obligatoire si type = NEWS).
     * @bodyParam url_link string Lien externe (optionnel pour NEWS). Example: "https://inov2b.com/portail"
     *
     * @response scenario=FAQ {
     *   "success": true,
     *   "message": "Contenu créé avec succès",
     *   "data": {
     *     "id": 1,
     *     "type": "FAQ",
     *     "question": "Comment suivre mon courrier ?",
     *     "answer": "Connectez-vous à l'application et allez dans 'Mes courriers'.",
     *     "status": "PUBLISHED",
     *     "tags": ["courrier","suivi"],
     *     "views_count": 0,
     *     "created_at": "2025-10-05T10:15:00Z"
     *   }
     * }
     *
     * @response scenario=NEWS {
     *   "success": true,
     *   "message": "Contenu créé avec succès",
     *   "data": {
     *     "id": 2,
     *     "type": "NEWS",
     *     "title": "Lancement du nouveau portail INOV’2B",
     *     "content": "Notre nouveau portail est en ligne 🎉 ...",
     *     "summary": "Le nouveau portail digital est disponible.",
     *     "status": "PUBLISHED",
     *     "tags": ["lancement","innovation"],
     *     "url_link": "https://inov2b.com/portail",
     *     "image_path": "uploads/news/logo.png",
     *     "views_count": 0,
     *     "created_at": "2025-10-05T10:16:00Z"
     *   }
     * }
     */
    public function store(ContentRequest $request)
    {
        $content = $this->content_service->create($request->all());
        return createdResponse('Contenu créé avec succès', new ContentResource($content));
    }


    /**
     * Obtenir un contenu
     *
     * Ce point de terminaison permet d'accéder à un contenu.
     *
     * @authenticated
     */
    public function show(Content $content)
    {
        $content = $this->content_service->getContentById($content->id);
        return successResponse('Contenu trouvé avec succès', new ContentResource($content));
    }

    /**
     * Mettre à jour un contenu
     *
     * Ce point de terminaison permet de mettre à jour un contenu.
     *
     * @authenticated
     */
    public function update(ContentRequest $request, Content $content)
    {
        $content = $this->content_service->update($content, $request->all());
        return successResponse('Contenu mis à jour avec succès', new ContentResource($content));
    }

    /**
     * Supprimer un contenu
     *
     * Ce point de terminaison permet de supprimer un contenu.
     *
     * @authenticated
     */
    public function destroy(Content $content)
    {
        $this->content_service->delete($content);
        return successResponse('Contenu supprimé avec succès');
    }

    /**
     * Mettre à jour le statut d'un contenu
     *
     * Ce point de terminaison permet de mettre à jour le statut d'un contenu.
     *
     * Les différents status que peut prendre le contenu sont :
     * DRAFT : Brouillon
     * PENDING : En attente
     * PUBLISHED : Publié
     * 
     * @authenticated
     */
    public function setStatus(Request $request, Content $content)
    {
        if ($request->status != 'DRAFT' && $request->status != 'ARCHIVED' && $request->status != 'PUBLISHED') {
            throw new BusinessRuleException('Le statut du contenu est invalide');
        }
        $content = $this->content_service->setStatus($content, $request->status);
        return successResponse('Statut du contenu mis à jour avec succès', new ContentResource($content));
    }
}
