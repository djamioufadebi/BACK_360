<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\Tag;

interface TagRepositoryInterface
{

    /**
     * Doit implémenter la méthode de récupération des étiquettes
     *
     * @param  mixed $request
     * @return AnonymousResourceCollection
     */
    public function getAllTags(Request $request): AnonymousResourceCollection;

    /**
     * Doit implémenter la méthode de récupération d'une étiquette par son uuid
     *
     * @param  mixed $uuid
     * @return Tag
     */
    public function findByUuid($uuid): Tag;

    /**
     * Doit implémenter la méthode de création d'une étiquette
     *
     * @param  mixed $data
     * @return Tag
     */
    public function create($data): Tag;
     
     /**
      * update
      *
      * @param  mixed $tag
      * @param  mixed $data
      * @return bool
      */
     public function update(Tag $tag, $data): bool;
     
     /**
      * delete
      *
      * @param  mixed $tag
      * @return bool
      */
     public function delete(Tag $tag): bool;

}
