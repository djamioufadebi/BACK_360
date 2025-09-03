<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Contracts\MailHistoryLogInterface;
use Modules\MailManagement\Transformers\MailHistoryLog\MailHistoryLogResource;

class MailHistoryLogRepository implements MailHistoryLogInterface
{


    public function getAll(Request $request)
    {
        return MailHistoryLog::with(['mail', 'doneBy', 'creator', 'editor'])->paginate($request->input('per_page', 10));
    }

    public function all(Request $request, MailItem $mail_item): AnonymousResourceCollection
    {
        $query = MailHistoryLog::with(['mail', 'doneBy', 'creator', 'editor'])
            ->where('mail_id', $mail_item->id)
            ->orderBy($request->input('sort', 'done_at'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where('action', 'like', '%' . $request->search . '%')
                ->orWhere('details->remarks', 'like', '%' . $request->search . '%');
        }

        return MailHistoryLogResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): ?MailHistoryLog
    {
        $historyLog = MailHistoryLog::with(['mail', 'doneBy', 'creator', 'editor'])->find($id);
        if (!$historyLog) {
            throw new ModelNotFoundException('Historique non trouvé');
        }
        return $historyLog;
    }

    public function findByUuid(string $uuid): ?MailHistoryLog
    {
        $historyLog = MailHistoryLog::with(['mail', 'doneBy', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$historyLog) {
            throw new ModelNotFoundException('Historique non trouvé');
        }
        return $historyLog;
    }

    public function create(array $data, MailItem $mail): MailHistoryLog
    {
        $data['mail_id'] = $mail->id;
        $data['done_by'] = auth()->id() ?? null; 
        $data['done_at'] = now();
        return MailHistoryLog::create($data);
    }

    public function update(MailItem $mail, MailHistoryLog $historyLog, array $data): MailHistoryLog
    {
        $data['updated_by'] = auth()->id() ?? $historyLog->updated_by;
        $historyLog->update($data);
        return $historyLog->load(['mail', 'doneBy', 'creator', 'editor']);
    }

    public function delete(MailItem $mail, MailHistoryLog $historyLog): bool
    {
        return $historyLog->delete();
    }

    public function getByMailId(int $mailId): AnonymousResourceCollection
    {
        $historyLogs = MailHistoryLog::with(['mail', 'doneBy', 'creator', 'editor'])
            ->where('mail_id', $mailId)
            ->orderBy('done_at', 'desc')
            ->paginate(10);
        return MailHistoryLogResource::collection($historyLogs);
    }
}