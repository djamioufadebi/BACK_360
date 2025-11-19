<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Banner;
use Modules\ClientManagement\Enums\BannerLocations;
use Modules\ClientManagement\Enums\BannerTypes;
use Modules\ClientManagement\Http\Requests\BannerRequest;
use Modules\ClientManagement\Services\BannerService;
use Modules\ClientManagement\Transformers\BannerLocationResource;
use Modules\ClientManagement\Transformers\BannerResource;
use Modules\ClientManagement\Transformers\BannerTypeResource;

/**
 * @group Gestion des bannières
 *
 * Ces points de terminaisons permettent de gérer les Bannières avec les potentiels clients.
 */
class BannerController extends Controller
{
    public function __construct(protected BannerService $banners_service) {}

    /**
     * Obtenir toutes les bannières
     *
     * Ce point de terminaison permet d'accéder à la liste des bannières.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $banners = $this->banners_service->getAllBanners($request);

        return successResponse('Liste des bannières', BannerResource::collection($banners));
    }

    /**
     * Créer une bannière
     *
     * Ce point de terminaison permet à l'employée de créer une bannière.
     *
     */
    public function store(BannerRequest $request)
    {
        $banner = $this->banners_service->createBanner($request->validated());
        return createdResponse('Bannière enregistrée avec succès', new BannerResource($banner));
    }

    /**
     * Obtenir le détail d'une bannière
     *
     * Ce point de terminaison permet d'avoir le détail d'une bannière.
     *
     * @authenticated
     *
     */
    public function show(Banner $banner)
    {
        $banner->loadMissing('creator');
        return successResponse('Détail bannière', new BannerResource($banner));
    }


    /**
     * Obtenir la mise à jour d'une bannière
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'une bannière.
     *     
     */
    public function update(BannerRequest $request, Banner $banner)
    {
        $banner = $this->banners_service->updateBanner($banner, $request->validated());
        return successResponse('Bannière mise à jour avec succès', new BannerResource($banner));
    }

    /**
     * Obtenir la suppression d'une bannière
     *
     * Ce point de terminaison permet de supprimer une bannière.
     *
     * @authenticated
     */
    public function destroy(Banner $banner)
    {
        $this->banners_service->deleteBanner($banner);
        return successResponse('Bannière supprimée avec succès');
    }

   
    /**
     * Changer le statut d'une bannière
     *
     * Ce point de terminaison permet de changer le statut d'une bannière (Activé ou Désactivé).
     *
     * @authenticated
     *
     */
    public function setStatus(Banner $banner)
    {
        $banner = $this->banners_service->setBannerStatus($banner);
        return successResponse('Statut changé avec succès', new BannerResource($banner));
    }

    /**
     * Obtenir la liste des types de bannière
     * 
     * Ce point de terminaison permet d'afficher les des types de bannière.
     *
     * @authenticated
     * 
     */
    public function bannerTypes()
    {
        $types = BannerTypes::toArray();

        $formatted_types = [];
        foreach ($types as $value => $label) {
            $formatted_types[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des types de bannière', BannerTypeResource::collection($formatted_types));
    }

    /**
     * Obtenir la liste des emplacements de bannière
     * 
     * Ce point de terminaison permet d'afficher les des emplacements de bannière.
     *
     * @authenticated
     * 
     */
    public function bannerLocations()
    {
        $locations = BannerLocations::toArray();

        $formatted_locations = [];
        foreach ($locations as $value => $label) {
            $formatted_locations[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des emplacements de bannière', BannerLocationResource::collection($formatted_locations));
    }
}
