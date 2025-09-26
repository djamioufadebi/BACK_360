<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\Tag;
use Modules\ProductManagement\Http\Requests\Tag\StoreTagRequest;
use Modules\ProductManagement\Http\Requests\Tag\UpdateTagRequest;
use Modules\ProductManagement\Services\TagService;
use Modules\ProductManagement\Transformers\TagResource;

/**
 * @group Gestion des Etiquettes - Admin 
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des administrateurs.
 */
class TagController extends Controller
{
    public function __construct(protected TagService $tag_service) {}

    /**
     * Obtenir toutes les étiquettes
     *
     * Ce point de terminaison permet d'accéder à la liste des étiquettes pour les administrateurs.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $tags = $this->tag_service->getAllTags($request);
        return successResponse('Liste des étiquettes', TagResource::collection($tags));
    }


    /**
     * Ajouter une étiquette
     *
     * Ce point de terminaison permet d'ajouter une étiquette.
     *
     * @authenticated
     *
     * @param  mixed $request
     * @return void
     */
    public function store(StoreTagRequest $request)
    {
        $validated_data = $request->validated();

        $tag = $this->tag_service->createTag($validated_data);

        return createdResponse('Etiquette ajoutée avec succès', new TagResource($tag));
    }


    /**
     * Obtenir la mise à jour d'une étiquette
     *
     * Ce point de terminaison permet d'avoir le détail d'une étiquette.
     *
     * @authenticated
     *
     * @param  mixed $request
     * @param  mixed $uuid
     * @return void
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $tag = $this->tag_service->updateTag($tag->uuid, $request->validated());
        return successResponse('Etiquette mise à jour avec succès', new TagResource($tag));
    }


    /**
     * Obtenir la suppression d'une étiquette
     *
     * Ce point de terminaison permet de supprimer une étiquette.
     *
     * @authenticated
     *
     * @param  mixed $uuid
     * @return void
     */
    public function destroy(Tag $tag)
    {
        $this->tag_service->deleteTag($tag->uuid);
        return successResponse('Etiquette supprimée avec succès');
    }

}
