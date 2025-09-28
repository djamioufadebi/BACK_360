<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Transformers\MailTreatmentResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Contracts\MailTreatmentInterface;
use Modules\MailManagement\Transformers\MailTreatmentAttachmentResource;

class MailTreatmentRepository implements MailTreatmentInterface
{
    use DynamicQueryTrait;
    public function all(Request $request, MailItem $mail_item) :AnonymousResourceCollection
    {
        $query = MailTreatment::with([ 'assignment.employees', 'assignment.departments', 'attachments'])
            ->orderBy($request->input('sort', 'created_at'), $request->input('order', 'desc'))->get();
       
       return MailTreatmentResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): MailTreatment
    {
        return MailTreatment::with(['assignment.employees', 'assignment.departments', 'attachments'])->find($id);
    }

    public function findByUuid(string $uuid): MailTreatment
    {
        return MailTreatment::with(['assignment.employees', 'assignment.departments', 'attachments'])->where('uuid', $uuid)->first();
    }

    public function findByMailId(int $mailId): ?MailTreatment
    {
        return MailTreatment::with(['assignment.employees', 'assignment.departments', 'attachments'])->where('mail_id', $mailId)->first();
    }

    public function findByMailAssignmentId(int $mailAssignmentId): ?MailTreatment
    {
        return MailTreatment::with(['assignment.employees', 'assignment.departments', 'attachments'])->where('mail_assignment_id', $mailAssignmentId)->first();
    }

    public function create(array $data) : MailTreatment
    {
        $mailTreatment = MailTreatment::create($data);
        return $mailTreatment->load('assignment.employees', 'assignment.departments', 'attachments');
    }

    public function update(MailTreatment $treatment, array $data): MailTreatment
    {
         $treatment->update($data);
        return $treatment->refresh()->load('assignment.employees', 'assignment.departments', 'attachments');
    }

    public function updateTreatment(MailTreatment $treatment, array $data): MailTreatment
    {
        $treatment->update($data);
        return $treatment->refresh()->load('assignment.employees', 'assignment.departments', 'attachments');
    }

    public function showTreatment(MailTreatment $treatment): MailTreatment
    {
        return $treatment->load('assignment.employees', 'assignment.departments', 'attachments');
    }

    public function destroy(MailTreatment $treatment): bool
    {
        $treatment->delete();
        return true;
    }

}