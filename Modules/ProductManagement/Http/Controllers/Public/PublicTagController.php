<?php

namespace Modules\ProductManagement\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Services\TagService;
use Modules\ProductManagement\Transformers\TagResource;

/**
 * @group Gestion des Produits - Public
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des clients.
 */
class PublicTagController extends Controller
{
    public function __construct(protected TagService $tag_service) {}

    /**
     * Obtenir toutes les étiquettes
     *
     * Ce point de terminaison permet d'accéder à la liste des étiquettes pour les administrateurs.
     *
     */
    public function index(Request $request)
    {
        $tags = $this->tag_service->getAllTags($request);
        return successResponse('Liste des étiquettes', TagResource::collection($tags));
    }

}
