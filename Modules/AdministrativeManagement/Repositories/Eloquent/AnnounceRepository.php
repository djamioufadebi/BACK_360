<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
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

    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {

        $user = Auth::user();
        $userId = $user->id;
        $employee = $user->target;
        $employeeId = $employee?->id;

        // Si user a permission "view_all_annonces" il voit tout, le créateur voit ce qu'il a créé, sinon il voit les publiés
        $canViewAll = $user->hasPermissionTo('view_all_annonces');
        $query = Announce::query()->orderByDesc('created_at');

        if (!$canViewAll) {
            // createur ou quand c'est publié "is_published"
            $query->where(function ($q) use ($userId) {
                $q->where('created_by', $userId)
                    ->orWhere(function ($q) {
                        $q->where('is_published', true);
                    });
            });
        }

        $searchableColumns = [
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
            'is_cancelled',
            'observation',
            'created_by',
            'updated_by',
            'status',
            'is_published',
            'is_active',
            'is_archived'
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
        $announces = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return AnnounceResource::collection($announces);
    }

    //getRecentAnnounces
    public function getRecentAnnounces(Request $request): AnonymousResourceCollection
    {
        $recentAnnounces = Announce::with(['creator', 'publishedBy', 'document'])->where('is_published', true)
            ->orderBy('publish_at', 'desc')
            ->limit(5)
            ->get();
        return AnnounceResource::collection($recentAnnounces);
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
