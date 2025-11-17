<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\AbsenceManagement\Entities\AbsenceAttachment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Transformers\AbsenceListResource;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceInterface;
use Modules\FileManagement\Services\DocumentService;

class AbsenceRepository implements AbsenceInterface
{
    use DynamicQueryTrait;

    public function __construct(protected DocumentService $document_service) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Absence::with(['employee', 'type', 'attachments', 'manager', 'hr'])
            ->orderByDesc('created_at');

        $searchable = [
            'status',
            'start_date',
            'end_date',
            'reason',
            'destination',
            'employee_id',
            'type_id',
            'periods',
            'business_days',
            'comment',
            'contact_phone',
            'address_during_absence',
            'metadata',
            'replacement_id',
            'requires_replacement',
            'requested_at',
            'manager_id',
            'manager_approved_at',
            'hr_id',
            'hr_approved_at',
            'rejected_by',
            'rejected_at',
            'rejected_reason',
            'canceled_by',
            'canceled_at',
        ];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $rows  = $this->applyDynamicPagination($query, $request, $searchable);

        return AbsenceListResource::collection($rows);
    }


    public function my(Request $request): AnonymousResourceCollection
    {
        $empId = Auth::user()?->target?->id;
        $rows = Absence::with(['type', 'attachments', 'replacement', 'manager', 'hr'])
            ->where('employee_id', $empId)
            ->orderByDesc('start_date')
            ->paginate($request->integer('per_page', 15));

        return AbsenceListResource::collection($rows);
    }



    // public function team(Request $request): AnonymousResourceCollection
    // {
    //     $managerId = Auth::user()?->target?->id;

    //     if (!$managerId) {
    //         return AbsenceListResource::collection(collect());
    //     }

    //     $absences = Absence::query()
    //         ->with([
    //             'employee' => fn($q) => $q->select('id', 'uuid', 'firstname', 'lastname', 'matricule', 'photo'),
    //             'type'     => fn($q) => $q->select('id', 'uuid', 'name', 'color'),
    //             'attachments',
    //         ])
    //         ->where(function ($query) use ($managerId) {
    //             // 1. Absences soumises de l'équipe (tous sauf draft)
    //             $query->whereHas('employee.department', function ($q) use ($managerId) {
    //                 $q->where('responsible_id', $managerId);
    //             })
    //                 ->where('status', '!=', 'draft')

    //                 // 2. OU : Ses propres brouillons (même s'il est manager)
    //                 ->orWhere(function ($q) use ($managerId) {
    //                     $q->where('employee_id', $managerId)
    //                         ->where('status', 'draft');
    //                 });
    //         })
    //         ->when($request->filled('status'), function ($query) use ($request) {
    //             $query->where('status', $request->status);
    //         })
    //         ->when($request->filled('search'), function ($query) use ($request) {
    //             $search = '%' . $request->search . '%';
    //             $query->whereHas(
    //                 'employee',
    //                 fn($q) =>
    //                 $q->whereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", [$search])
    //                     ->orWhere('matricule', 'like', $search)
    //             )
    //                 ->orWhereHas('type', fn($q) => $q->where('name', 'like', $search));
    //         })
    //         ->orderByRaw("
    //         CASE 
    //             WHEN employee_id = ? AND status = 'draft' THEN 0  -- Ses drafts en premier
    //             WHEN status = 'pending' THEN 1
    //             ELSE 2 
    //         END
    //     ", [$managerId])
    //         ->orderBy('start_date', 'desc')
    //         ->orderBy('created_at', 'desc')
    //         ->paginate($request->integer('per_page', 15));

    //     $absences->appends($request->query());

    //     return AbsenceListResource::collection($absences);
    // }


    public function team(Request $request): AnonymousResourceCollection
    {
        $empId = Auth::user()?->target?->id;
        //si la demande est soumise déjà si c'est pas lui qui l'a créé
        $absences = Absence::with(['employee', 'type'])
            // ->where('status', '!=', 'draft')
            ->whereHas('employee.department', fn($q) => $q->where('responsible_id', $empId))
            ->orderByDesc('start_date')
            ->paginate($request->integer('per_page', 15));

        return AbsenceListResource::collection($absences);
    }

    public function findByUuid(string $uuid): Absence
    {
        return Absence::with(['employee', 'type', 'attachments', 'document', 'manager', 'hr'])->where('uuid', $uuid)->firstOrFail();
    }


    public function findById(int $id): ?Absence
    {
        return Absence::with(['employee', 'type', 'attachments', 'document', 'manager', 'hr'])->find($id);
    }


    public function create(array $data): Absence
    {
        $absence = Absence::create($data);
        if (isset($data['attachments']) && $data['attachments']) {
            foreach ($data['attachments'] as $attachment) {
                $document = $this->document_service->createDocument($absence, $attachment, 'absence_attachments');
                // associer le document à la table MessageAttachment
                AbsenceAttachment::create([
                    'absence_id' => $absence->id,
                    'file_path' => $document->document_path,
                    'file_name' => $document->document_title,
                    'file_type' => $document->document_type,
                    'file_size' => $document->document_size
                ]);
            }
        }
        return $absence->fresh(['employee', 'type', 'attachments', 'document', 'manager', 'hr']);
    }


    public function update(Absence $absence, array $data): Absence
    {
        $absence->update($data);
        // Gestion du document
        $existingDocument = $absence->document()->first();

        if (isset($data['attachments']) && $data['attachments']) {
            foreach ($data['attachments'] as $attachment) {
                $document = $this->document_service->updateDocument(
                    $existingDocument,
                    $absence,
                    $attachment,
                    'absence_attachments'
                );
                AbsenceAttachment::create([
                    'absence_id' => $absence->id,
                    'file_path' => $document->document_path,
                    'file_name' => $document->document_title,
                    'file_type' => $document->document_type,
                    'file_size' => $document->document_size
                ]);
            }
        } elseif ($existingDocument) {
            $this->document_service->deleteDocument($existingDocument, 'absence_attachments');
            AbsenceAttachment::where('absence_id', $absence->id)->delete();
        }

        return $absence->fresh(['employee', 'type', 'attachments']);
    }


    public function delete(Absence $absence): bool
    {
        $attachments = AbsenceAttachment::where('absence_id', $absence->id)->get();
        foreach ($attachments as $attachment) {
            $document = $attachment->document()->first();
            if ($document) {
                $this->document_service->deleteDocument($document, 'absence_attachments');
            }
            $attachment->delete();
        }
        $absenceDocument = $absence->document()->first();
        if ($absenceDocument) {
            $this->document_service->deleteDocument($absenceDocument, 'absence_attachments');
        }
        $absence->delete();
        return true;
    }
}
