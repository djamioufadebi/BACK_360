<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\Basket;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Services\BasketService;

use Modules\MailManagement\Http\Requests\StoreBasketRequest;
use Modules\MailManagement\Http\Requests\UpdateBasketRequest;
use Modules\MailManagement\Transformers\Basket\BasketResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Http\Requests\Basket\BasketItemsRequest;

/**
 * @group Administrative Management - Baskets (Bannettes)
 * @subgroup Mail Management
 * Bannettes (vues dynamiques) sur les courriers
 */
class BasketController extends Controller
{
    public function __construct(protected BasketService $basket_service) {}

    /**
     * Liste des bannettes visibles pour l'utilisateur
     * @authenticated
     * @queryParam search string Recherche par label/code. Exemple: traiter
     * @queryParam per_page integer nullable Nombre par page. Exemple: 20
     * @responseFile 200 responses/baskets/index.json
     */
    public function index(Request $request)
    {
        $baskets = $this->basket_service->all($request);
        return successResponse('Liste des bannettes', BasketResource::collection($baskets));
    }

    /**
     * Créer une bannette
     * @authenticated
     * @bodyParam label string required Nom. Exemple: À traiter
     * @bodyParam code string nullable Code. Exemple: inbox_to_process
     * @bodyParam description string nullable Description. Exemple: Bannette pour les courriers à traiter
     * @bodyParam color string nullable Couleur. Exemple: #FF0000
     * @bodyParam icon string nullable Icône. Exemple: inbox
     * @bodyParam type string required system|shared|personal. Exemple: system
     * @bodyParam scope string required current|history|both. Exemple: current
     * @bodyParam filter_mode string required json|sql. Exemple: json
     * @bodyParam filter_json object nullable Règles JSON.
     * @bodyParam filter_sql string nullable Sous-requête SQL retournant des mail_ids.
     * @bodyParam options object nullable Options UI.
     * @bodyParam is_active boolean nullable Actif. Exemple: true
     * @bodyParam order_index integer nullable Index d'ordre. Exemple: 1
     * @bodyParam visibilities array nullable Partage {type,id,permission}.
     */
    public function store(StoreBasketRequest $request)
    {
        $basket = $this->basket_service->createBasket($request->validated());
        return successResponse('Bannette créée', new BasketResource($basket));
    }

    /**
     * Détails d'une bannette
     * @authenticated
     * @urlParam basket string required UUID de la bannette.
     */
    public function show(Basket $basket)
    {
        $basket = $this->basket_service->getBasketById($basket->id);
        return successResponse('Bannette', new BasketResource($basket->load('visibilities','favorites')));
    }

    /**
     * Mettre à jour une bannette
     * @authenticated
     * @urlParam basket string required UUID.
     * @bodyParam label string nullable Nom. Exemple: À traiter
     * @bodyParam code string nullable Code. Exemple: inbox_to_process
     * @bodyParam description string nullable Description. Exemple: Bannette pour les courriers à traiter
     * @bodyParam color string nullable Couleur. Exemple: #FF0000
     * @bodyParam icon string nullable Icône. Exemple: inbox
     * @bodyParam type string nullable system|shared|personal. Exemple: system
     * @bodyParam scope string nullable current|history|both. Exemple: current
     * @bodyParam filter_mode string nullable json|sql. Exemple: json
     * @bodyParam filter_json object nullable Règles JSON.
     * @bodyParam filter_sql string nullable Sous-requête SQL retournant des mail_ids.
     * @bodyParam options object nullable Options UI.
     * @bodyParam is_active boolean nullable Actif. Exemple: true
     * @bodyParam order_index integer nullable Index d'ordre. Exemple: 1
     * @bodyParam visibilities array nullable Partage {type,id,permission}.
     */
    public function update(Basket $basket, UpdateBasketRequest $request)
    {
        $basket = $this->basket_service->updateBasket($basket, $request->validated());
        return successResponse('Bannette mise à jour', new BasketResource($basket));
    }

    /**
     * Supprimer une bannette
     * @authenticated
     * @urlParam basket string required UUID.
     */
    public function destroy(Basket $basket)
    {
        $this->basket_service->deleteBasket($basket);
        return successResponse('Bannette supprimée');
    }

    /**
     * Items d'une bannette (courriers)
     * @authenticated
     * @urlParam basket string required UUID.
     * @queryParam per_page integer nullable Nombre par page. Exemple: 15
     */
    public function items(Basket $basket, BasketItemsRequest $request)
    {
        $items = $this->basket_service->getBasketItems($basket, $request);
        return $items->response();
        //return successResponse('Liste des courriers de la bannette', $items);
    }

    /**
     * Basculer en favori / retirer des favoris
     * @authenticated
     * @urlParam basket string required UUID.
     */
    public function toggleFavorite(Basket $basket)
    {
        $this->basket_service->toggleFavoriteBasket($basket);
        return successResponse('Favori mis à jour');
    }

    /**
     * Mes bannettes favorites
     * @authenticated
     * @queryParam per_page integer nullable Nombre par page. Exemple: 30
     */
    public function favorites(Request $request)
    {
        $baskets = $this->basket_service->getFavorites($request);
        return successResponse('Bannettes favorites', BasketResource::collection($baskets));
    }
    
    public function assigned(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getAssigned($basket, $request);
        return successResponse('Courriers assignés', MailItemResource::collection($mails));
    }
    
    public function submitted(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getSubmitted($basket, $request);
        return successResponse('Courriers soumis', MailItemResource::collection($mails));
    }

    public function inProgress(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getInProgress($basket, $request);
        return successResponse('Courriers en cours', MailItemResource::collection($mails));
    }
    
    public function completed(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getCompleted($basket, $request);
        return successResponse('Courriers terminés', MailItemResource::collection($mails));
    }

    public function sent(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getSent($basket, $request);
        return successResponse('Courriers envoyés', MailItemResource::collection($mails));
    }   

    public function returned(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getReturned($basket, $request);
        return successResponse('Courriers retournés', MailItemResource::collection($mails));
    }

    public function draft(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getDraft($basket, $request);
        return successResponse('Courriers brouillon', MailItemResource::collection($mails));
    }

    public function finalised(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getFinalised($basket, $request);
        return successResponse('Courriers finalisés', MailItemResource::collection($mails));
    } 
    
    public function indexedIncoming(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getIndexedIncoming($basket, $request);
        return successResponse('Courriers arrivés indexés', MailItemResource::collection($mails));
    }

    public function indexedOutgoing(Basket $basket, Request $request)
    {
        $mails = $this->basket_service->getIndexedOutgoing($basket, $request);
        return successResponse('Courriers Départ indexés', MailItemResource::collection($mails));
    }

}
