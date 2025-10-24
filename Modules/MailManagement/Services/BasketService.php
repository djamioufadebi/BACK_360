<?php

namespace Modules\MailManagement\Services;

use Modules\MailManagement\Repositories\Eloquent\BasketRepository;
use Illuminate\Http\Request;
use Modules\MailManagement\Entities\Basket;

class BasketService
{
    public function __construct(protected BasketRepository $basketRepository) {}

    public function all(Request $request)
    {
        return $this->basketRepository->all($request);
    }
    public function getBasketByUuid(string $uuid): Basket
    {
        return $this->basketRepository->findByUuid($uuid);
    }

    public function getBasketById(int $id): Basket
    {
        return $this->basketRepository->findById($id);
    }

    public function createBasket(array $data): Basket
    {
        return $this->basketRepository->create($data);
    }
    public function updateBasket(Basket $basket, array $data): Basket
    {
        return $this->basketRepository->update($basket, $data);
    }
    public function deleteBasket(Basket $basket): bool
    {
        return $this->basketRepository->delete($basket);
    }

    public function getBasketItems(Basket $basket, Request $request)
    {
        return $this->basketRepository->getItems($basket, $request);
    }
    public function toggleFavoriteBasket(Basket $basket): void
    {
        $this->basketRepository->toggleFavorite($basket);
    }
    public function getFavorites(Request $request)
    {
        return $this->basketRepository->favorites($request);
    }
}
