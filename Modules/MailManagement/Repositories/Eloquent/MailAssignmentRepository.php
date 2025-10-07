<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Contracts\MailAssignmentInterface;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;

class MailAssignmentRepository implements MailAssignmentInterface
{

    public function getAllMailAssignments(Request $request)
    {
        $query = MailAssignment::with(['mailItem', 'employees', 'departments'])
            ->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $query->whereHas('mailItem', function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%');
            });
        }

        return MailAssignmentResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function all(Request $request, MailItem $mail): AnonymousResourceCollection
    {
        $query = MailAssignment::with(['mailItem', 'employees', 'departments'])
            ->where('mail_id', $mail->id)
            ->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $query->whereHas('mailItem', function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%');
            });
        }

        return MailAssignmentResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): MailAssignment
    {
        $assignment = MailAssignment::with(['mailItem', 'employees', 'departments'])->find($id);
        if (!$assignment) {
            throw new ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment;
    }

    public function findByUuid(string $uuid): MailAssignment
    {
        $assignment = MailAssignment::with(['mailItem', 'employees', 'departments'])->where('uuid', $uuid)->first();
        if (!$assignment) {
            throw new ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment;
    }

    public function create(array $data, MailItem $mail): MailAssignment
    {
        $assignment = MailAssignment::create(array_merge($data, ['mail_id' => $mail->id]));
        return $assignment;
    }

    public function forwardAssignment(array $data, MailAssignment $assignment): MailAssignment
    {
        $assignment = MailAssignment::create(array_merge($data, ['mail_id' => $assignment->mail_id]));
        $assignment->loadMissing(['mailItem', 'parent', 'employees', 'departments']);
        return $assignment;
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
        return MailAssignment::with(['mailItem', 'employees', 'departments' ])->where('mail_id', $mailId)->first();
    }

    
}