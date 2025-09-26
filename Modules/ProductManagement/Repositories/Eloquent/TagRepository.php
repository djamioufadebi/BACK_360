<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\Tag;
use Modules\ProductManagement\Repositories\Contracts\TagRepositoryInterface;
use Modules\ProductManagement\Transformers\TagResource;

class TagRepository implements TagRepositoryInterface
{
    /**
     * Retourne la liste des étiquettes dans une collection
     *
     * @return Collection
     */
    public function getAllTags(Request $request): AnonymousResourceCollection
    {
        // Pour chainer ou construire notre requête
        $query = Tag::query();
        $query->with('products');
        $tags = customMultipleResearch(
            $query,
            $request->all(),
            ['name'],
            ''
        );

        return TagResource::collection($tags);
    }

    /**
     * Retourne une étiquette par son uuid
     *
     * @param  mixed  $uuid
     */
    public function findByUuid($uuid): Tag
    {
        return Tag::where('uuid', $uuid)->firstOrFail();
    }  
 
    /**
     * Retourne une étiquette après création
     *
     * @param  mixed  $data
     */
    public function create($data): Tag
    {
        return Tag::create($data);
    }

  
    /**
     * Retourne une catégorie après mise à jour
     *
     * @param  mixed $tag
     * @param  mixed $data
     * @return bool
     */
    public function update(Tag $tag, $data): bool
    {
        $updated = $tag->update($data);

        return $updated;
    }

    /**
     * Retourne une valeur booléenne suite à la suppression
     *
     * @param  mixed $tag
     * @return bool
     */
    public function delete(Tag $tag): bool
    {
        return $tag->delete();
    }

}
