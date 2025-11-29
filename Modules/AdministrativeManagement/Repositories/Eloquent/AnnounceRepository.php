<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\FileManagement\Services\DocumentService;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\AnnounceRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Announce\AnnounceResource;
use Modules\AdministrativeManagement\Repositories\Contracts\AnnounceInterface;

class AnnounceRepository implements AnnounceInterface
{
    public function __construct(protected DocumentService $document_service) {}
    
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Announce::query()->orderBy('created_at', 'desc');
        
        $announces = customMultipleResearch(
            $query,
            $request->only([
                'q',
                'filter_by_id',
                'sort_by',
                'sort_order',
                'per_page'
            ]),
            [
                'name',
                'description',
                'department_manager',
                'title',
                'slug',
                'content',
                'priority',
                'category',
                'visibility_scope',
                'target_departments',
                'published_by',
                'publish_at',
                'expiration_date',
                'is_archived',
                'file_path',
                'created_by',
                'updated_by',
                'status'
            ],
            'id'
        );

        if ($announces->isEmpty()) {
            Log::warning('Aucune donnée d\'annonce trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return AnnounceResource::collection($announces);
    }

    public function create(array $data): Announce
    {
        return DB::transaction(function () use ($data) {
            $announce = Announce::create($data);
            if (isset($data['document_path']) && $data['document_path']) {
               $this->document_service->createDocument($announce, $data['document_path'], 'announces_attachments');
            }
            return $announce;
        });
    }

    public function findByUuid($uuid): Announce
    {
        $announce = Announce::where('uuid', $uuid)->first();
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function findById($id): Announce
    {
        $announce = Announce::find($id);
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function findBySlug(string $slug): Announce
    {
        $announce = Announce::where('slug', $slug)->first();
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function update(Announce $announce, array $data): Announce
    {
        return DB::transaction(function () use ($announce, $data) {
            $announce->update($data);
            $existingDocument = $announce->document()->first();
            if (isset($data['document_path']) && $data['document_path']) {
                $this->document_service->updateDocument(
                    $existingDocument,
                    $announce,
                    $data['document_path'],
                    'announces_attachments'
                );
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'announces_attachments');
            }
            return $announce;
        });
    }

    public function delete(Announce $announce): bool
    {
        return DB::transaction(function () use ($announce) {
            $announce->delete();
            if ($announce->document()->first()) {
                $this->document_service->deleteDocument($announce->document()->first(), 'announces_attachments');
            }
            return true;
        });
    }
}
