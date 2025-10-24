<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\Basket;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface BasketRepositoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Basket;
    public function create(array $data): Basket;
    public function update(Basket $basket, array $data): Basket;
    public function delete(Basket $basket): bool;

     /** Récupère les MailItems d’une bannette (pagination) */
    public function getItems(Basket $basket, Request $request): AnonymousResourceCollection;

    /** Favoris */
    public function toggleFavorite(Basket $basket): void;
    public function favorites(Request $request): AnonymousResourceCollection;
}