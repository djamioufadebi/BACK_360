<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Modules\MailManagement\Repositories\Contracts\MailAssignmentInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;
use Modules\MailManagement\Entities\MailItem;

class MailAssignmentRepository implements MailAssignmentInterface
{

    public function getAllMailAssignments(Request $request)
    {
        $query = MailAssignment::with(['mailItem', 'assignedTo'])
            ->orderBy($request->input('sort', 'deadline'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->whereHas('mailItem', function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%');
            });
        }

        return MailAssignmentResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function all(Request $request, MailItem $mail): AnonymousResourceCollection
    {
        $query = MailAssignment::with(['mailItem', 'assignedTo'])
            ->where('mail_id', $mail->id)
            ->orderBy($request->input('sort', 'deadline'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->whereHas('mailItem', function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%');
            });
        }

        return MailAssignmentResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): MailAssignment
    {
        $assignment = MailAssignment::with(['mailItem', 'assignedTo'])->find($id);
        if (!$assignment) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment;
    }

    public function findByUuid(string $uuid): MailAssignment
    {
        $assignment = MailAssignment::with(['mailItem', 'assignedTo'])->where('uuid', $uuid)->first();
        if (!$assignment) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment;
    }

    public function create(array $data, MailItem $mail): MailAssignment
    {
        return MailAssignment::create(array_merge($data, ['mail_id' => $mail->id]));
    }

    public function update(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
        $assignment->update($data);
        return $assignment->refresh();
    }

   


    public function delete(MailItem $mail, MailAssignment $assignment): bool
    {
        return $assignment->delete();
    }

    public function findByMailId(int $mailId): ?MailAssignment
    {
        return MailAssignment::with(['mailItem', 'assignedTo' ])->where('mail_id', $mailId)->first();
    }

    
}