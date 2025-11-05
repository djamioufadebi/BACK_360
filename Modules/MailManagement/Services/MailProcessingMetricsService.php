<?php

namespace Modules\MailManagement\Services;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailHistoryLog;
use Modules\MailManagement\Enums\MailActionType;
class MailProcessingMetricsService 
{
    /**
     * Calcule start/fin/durée pour un courrier.
     * @param  MailItem           $mail
     * @param  Collection|null    $preloadedLogs  (optionnel) si relation historyLogs déjà chargée
     */
    public function compute(MailItem $mail, ?Collection $preloadedLogs = null): array
    {
        $actions = [
            MailActionType::TREATMENT_STORED->value,
            MailActionType::CLOSED->value,
        ];

        $logs = $preloadedLogs
            ? $preloadedLogs->whereIn('action', $actions)
            : MailHistoryLog::where('mail_id', $mail->id)
                ->whereIn('action', $actions)
                ->get(['action','done_at']);

        $startAt = $logs->where('action', MailActionType::TREATMENT_STORED->value)->min('done_at');
        $endAt   = $logs->where('action', MailActionType::CLOSED->value)->max('done_at');

        $start = $startAt ? Carbon::parse($startAt) : null;
        $end   = $endAt   ? Carbon::parse($endAt)   : null;

        $durationSeconds = ($start && $end) ? $start->diffInSeconds($end) : null;

        //return metrics
        return [
            'processing_started_at'        => $start?->toDateTimeString(),
            'processing_completed_at'      => $end?->toDateTimeString(),
            'processing_duration_seconds'  => $durationSeconds,
            'processing_duration_human'    => $durationSeconds ? $this->humanize($durationSeconds) : null,
        ];
    }


    public function computeBulk(array $mailIds): array
    {
        if (empty($mailIds)) return [];

        $startAction = MailActionType::TREATMENT_STORED->value;
        $endAction   = MailActionType::CLOSED->value;

        $rows = DB::table('mail_history_logs')
            ->select(
                'mail_id',
                DB::raw("MIN(CASE WHEN action = '$startAction' THEN done_at END) AS start_at"),
                DB::raw("MAX(CASE WHEN action = '$endAction' THEN done_at END) AS end_at")
            )
            ->whereIn('mail_id', $mailIds)
            ->groupBy('mail_id')
            ->get();

        $out = [];
        foreach ($rows as $r) {
            $start = $r->start_at ? Carbon::parse($r->start_at) : null;
            $end   = $r->end_at   ? Carbon::parse($r->end_at)   : null;
            $dur   = ($start && $end) ? $start->diffInSeconds($end) : null;

            $out[(int)$r->mail_id] = [
                'processing_started_at'        => $start?->toDateTimeString(),
                'processing_completed_at'      => $end?->toDateTimeString(),
                'processing_duration_seconds'  => $dur,
                'processing_duration_human'    => $dur ? $this->humanize($dur) : null,
            ];
        }
        return $out;
    }

    private function humanize(int $seconds): string
    {
        $days = intdiv($seconds, 86400); $seconds %= 86400;
        $hours = intdiv($seconds, 3600); $seconds %= 3600;
        $mins = intdiv($seconds, 60); $secs = $seconds % 60;

        $parts = [];
        if ($days)  $parts[] = $days.' j';
        if ($hours) $parts[] = $hours.' h';
        if ($mins)  $parts[] = $mins.' min';
        if (!$days && !$hours && !$mins) $parts[] = $secs.' s';
        return implode(' ', $parts);
    }
}