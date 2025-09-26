<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\Document;
use Modules\ProductManagement\Repositories\Contracts\DocumentRepositoryInterface;

class DocumentRepository implements DocumentRepositoryInterface
{
    public function create($data): Document
    {
        return Document::create($data);
    }

    public function update($uuid, $data): Document
    {
        $document = Document::where('uuid', $uuid)->first();
        if(!$document){
            throw new ModelNotFoundException("Document non trouvé");
        }
        $document->update($data);
        return $document;
    }

    public function delete(Document $document): bool
    {
        return $document->delete();
    }
}
