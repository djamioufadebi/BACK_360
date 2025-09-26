<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Modules\ProductManagement\Entities\Document;

interface DocumentRepositoryInterface
{
    /**
     * create
     *
     * @param  mixed $data
     * @return Document
     */
    public function create($data): Document;


    /**
     * update
     *
     * @param  mixed $uuid
     * @param  mixed $data
     * @return Document
     */
    public function update($uuid, $data): Document;

    /**
     * delete
     *
     * @param  mixed $document
     * @return bool
     */
    public function delete(Document $document): bool;
}
