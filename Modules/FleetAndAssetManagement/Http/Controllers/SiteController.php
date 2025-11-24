<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Services\SiteService;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreSiteRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateSiteRequest;

class SiteController extends Controller
{
   /**
     * @group Gestion des Sites 
     *
     * Ces points de terminaisons permettent de gérer les sites.
     */
   public function __construct(protected SiteService $site_service) {}

   public function index(Request $request)
   {
      $sites = $this->site_service->getAll($request);
      return successResponse('Liste des sites', SiteResource::collection($sites));
   }

   /**
    * Obtenir le détail d'un site
    *
    * Ce point de terminaison permet d'accéder au détail d'un site par son uuid.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID du site.
    */
   public function show(Site $site)
   {
    $site = $this->site_service->findById($site->id);
    $site->loadMissing([
      'creator',
      'editor',
      'equipments'
    ]);
      return successResponse('Détail du site', new SiteResource($site));
   }

   /**
    * Créer un site
    *
    * Ce point de terminaison permet de créer un site.
    *
    * @authenticated
    * @bodyParam name string required Le nom du site.
    * @bodyParam description string nullable La description du site.
    * @bodyParam address string nullable L'adresse du site.
    * @bodyParam city string nullable La ville du site.
    * @bodyParam state string nullable Le state du site.
    * @bodyParam zip_code string nullable Le code postal du site.
    * @bodyParam country string nullable Le pays du site.
    * @bodyParam latitude string nullable La latitude du site.
    * @bodyParam longitude string nullable La longitude du site.
    * @bodyParam is_active bool nullable Statut du site.
    */
   public function store(StoreSiteRequest $request)
   {
      $site = $this->site_service->createSite($request->validated());
      $site->loadMissing([
        'creator',
        'editor',
        'equipments',
        'manager'
      ]);
      return successResponse('Site enregistré avec succès', new SiteResource($site));
   }

   /**
    * Mettre à jour un site
    *
    * Ce point de terminaison permet de mettre à jour un site.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID du site.
    * @bodyParam name string required Le nom du site.
    * @bodyParam description string nullable La description du site.
    * @bodyParam address string nullable L'adresse du site.
    * @bodyParam city string nullable La ville du site.
    * @bodyParam state string nullable Le state du site.
    * @bodyParam zip_code string nullable Le code postal du site.
    * @bodyParam country string nullable Le pays du site.
    * @bodyParam latitude string nullable La latitude du site.
    * @bodyParam longitude string nullable La longitude du site.
    * @bodyParam is_active bool nullable Statut du site.
    */
   public function update(UpdateSiteRequest $request, Site $site)
   {
      $site = $this->site_service->updateSite($site, $request->validated());
      $site->loadMissing([
        'creator',
        'editor',
        'equipments',
        'manager'
      ]);
      return successResponse('Site mis à jour avec succès', new SiteResource($site));
   }

   /**
    * Supprimer un site
    *
    * Ce point de terminaison permet de supprimer un site.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID du site.
    */
   public function destroy(Site $site)
   {
      $site = $this->site_service->deleteSite($site);
      return successResponse('Site supprimé avec succès');
   }

   public function getEquipments(Site $site)
   {
      $site = $this->site_service->getEquipments($site);
      return successResponse('Liste des équipements', new SiteResource($site));
   }

   /**
    * Activer/Desactiver un site
    *
    * Ce point de terminaison permet d'activer/desactiver un site.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID du site.
    */
   public function activate(Site $site)
   {
    $site = $this->site_service->activate($site);
    $custom_message = $site->is_active ? 'activé' : 'desactivé';
    return successResponse('Site ' . $custom_message . ' avec succès', new SiteResource($site));
   }
}
