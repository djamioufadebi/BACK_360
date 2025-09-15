<?php

namespace Modules\FileManagement\Repositories\DocumentRepository;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FileManagement\Entities\Document;
use Modules\FileManagement\Repositories\Contracts\DocumentRepoInterface;

class DocumentRepository implements DocumentRepoInterface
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