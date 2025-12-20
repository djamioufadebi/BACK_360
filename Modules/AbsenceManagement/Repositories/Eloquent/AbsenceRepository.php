<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\FileManagement\Services\DocumentService;
use Modules\AbsenceManagement\Entities\AbsenceAttachment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Transformers\AbsenceListResource;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceInterface;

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

    public function myAbsence(Request $request): AnonymousResourceCollection
    {
        $employeeId = getConnectedEmployeeId();
        $rows = Absence::with(['type', 'attachments', 'replacement', 'manager', 'hr'])
            ->whereIn('status', ['approved_manager', 'approved_hr'])
            ->where('employee_id', $employeeId)
                ->orderByDesc('start_date');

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

        $query = $this->applyDynamicSearch($rows, $request, $searchable);
        $rows  = $this->applyDynamicPagination($query, $request, $searchable);

        return AbsenceListResource::collection($rows);
    }

    public function myRequest(Request $request): AnonymousResourceCollection
    {
        $employeeId = getConnectedEmployeeId();
        $myrequests = Absence::with(['type', 'attachments', 'replacement', 'manager', 'hr'])
            ->where('employee_id', $employeeId)->whereIn('status', ['draft', 'pending'])
                ->orderByDesc('start_date');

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

        $query = $this->applyDynamicSearch($myrequests, $request, $searchable);
        $rows  = $this->applyDynamicPagination($query, $request, $searchable);

        return AbsenceListResource::collection($rows);
    }

    public function teamAbsences(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employeeId = getConnectedEmployeeId();

        $departmentId = getConnectedEmployeeDepartmentId();
        $departementFilsIds = $this->getDepartmentTreeIds($departmentId);
        //recuperer tous les user_id des employés de ces departementsFilsIds
        $employeeIds = Employee::whereIn('department_id', $departementFilsIds)->pluck('id')->toArray();
        $canViewEntityPlannings = $user->hasPermissionTo('view_entity_absences');
        if ($canViewEntityPlannings) {
            $absences = Absence::with(['employee', 'type'])
            ->whereIn('status', ['approved_manager', 'approved_hr'])
            ->whereIn('employee_id', $employeeIds)
            ->orderByDesc('start_date');
        }
        else {
            throw new BusinessRuleException('Vous n\'avez pas la permission de voir les absences de l\'équipe.');
            //  $employeeIds = [$employee->id];
            //  $absences = Absence::with(['employee', 'type'])
            // ->whereIn('status', ['approved_manager', 'approved_hr'])
            // ->whereIn('employee_id', $employeeIds)
            // ->orderByDesc('start_date');
        }
       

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

        $query = $this->applyDynamicSearch($absences, $request, $searchable);
        $rows  = $this->applyDynamicPagination($query, $request, $searchable);

        return AbsenceListResource::collection($rows);
    }

    private function getCurrentUserDepartmentTreeIds(): array
    {
        $user = Auth::user();
        $employee = $user->target;
        if (!$employee?->department_id) {
            return [];
        }
        return $this->getDepartmentTreeIds($employee->department_id);
    }

    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }
        return array_unique($ids);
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
