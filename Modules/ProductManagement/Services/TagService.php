<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\Tag;
use Modules\ProductManagement\Repositories\Eloquent\TagRepository;

class TagService 
{
    public function __construct(protected TagRepository $tag_repository) {}

    /**
     * Appelle le repository pour récupérer la liste des étiquettes
     *
     * @param  mixed  $request
     * @return void
     */
    public function getAllTags(Request $request)
    {
        return $this->tag_repository->getAllTags($request);
    }

    /**
     * Appelle le repository pour récupérer une étiquette par son uuid
     *
     * @param  mixed  $uuid
     */
    public function getTagByUuid($uuid): Tag
    {
        $tag = $this->tag_repository->findByUuid($uuid);
        if (! $tag) {
            throw new ModelNotFoundException('Etiquette non trouvée.');
        }

        return $tag;
    }

    /**
     * Appelle le repository pour créer une étiquette
     *
     * @param  mixed  $data
     */
    public function createTag($data): Tag
    {
        $tag = $this->tag_repository->create($data);

        return $tag;
    }

    /**
     * Appelle le repository pour mettre à jour une étiquette
     *
     * @param  mixed  $uuid
     * @param  mixed  $data
     */
    public function updateTag($uuid, $data): Tag
    {
        $tag = $this->getTagByUuid($uuid);

        $this->tag_repository->update($tag, $data);
        return $tag;
    }


    /**
     * Appelle le repository pour supprimer une étiquette
     *
     * @param  mixed $uuid
     * @return bool
     */
    public function deleteTag($uuid): bool
    {
        $tag = $this->getTagByUuid($uuid);
        // // Si la catégorie a au moins un produit
        // if (count($category->products) > 0) {
        //     throw new BusinessRuleException('Impossible de supprimer cette catégorie. Un produit au moins y est associé.');
        // }
        return $this->tag_repository->delete($tag);
    }
}