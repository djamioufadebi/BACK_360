<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Modules\MailManagement\Repositories\Contracts\MailAssignmentInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;

class MailAssignmentRepository implements MailAssignmentInterface
{
    public function all(Request $request): AnonymousResourceCollection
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

    public function findById(int $id): MailAssignment
    {
        return MailAssignment::with(['mailItem', 'assignedTo'])->find($id);
    }

    public function findByUuid(string $uuid): MailAssignment
    {
        return MailAssignment::with(['mailItem', 'assignedTo'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): MailAssignment
    {
        return MailAssignment::create($data);
    }

    public function update(MailAssignment $assignment, array $data): MailAssignment
    {
        $assignment->update($data);
        return $assignment;
    }

    public function delete(MailAssignment $assignment): bool
    {
        return $assignment->delete();
    }

    public function findByMailId(int $mailId): MailAssignment
    {
        return MailAssignment::where('mail_id', $mailId)->first();
    }
}