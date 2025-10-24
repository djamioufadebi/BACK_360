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
     * @bodyParam type string required system|shared|personal. Exemple: system
     * @bodyParam scope string required current|history|both. Exemple: current
     * @bodyParam filter_mode string required json|sql. Exemple: json
     * @bodyParam filter_json object nullable Règles JSON.
     * @bodyParam filter_sql string nullable Sous-requête SQL retournant des mail_ids.
     * @bodyParam options object nullable Options UI.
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
        $items = $this->basket_service->getBasketItems($basket, $request->validated());
        return successResponse('Liste des courriers de la bannette', $items);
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
}
