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
        $query = MailAssignment::with(['mailItem', 'employee'])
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
        $query = MailAssignment::with(['mailItem', 'employee'])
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
        return MailAssignment::with(['mailItem', 'employee'])->find($id);
    }

    public function findByUuid(string $uuid): MailAssignment
    {
        return MailAssignment::with(['mailItem', 'employee'])->where('uuid', $uuid)->first();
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

    public function findByMailId(int $mailId): MailAssignment
    {
        return MailAssignment::where('mail_id', $mailId)->first();
    }

    
}