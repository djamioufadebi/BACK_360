<?php

namespace Modules\Audit\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Modules\Audit\Transformers\ActivityResource;

/**
 *  @group Gestion des Audits
 *
 * Ces points de terminaisons permettent de gérer les audits.
 */
class ActivityLogController extends Controller
{
    // GET /api/audit/logs
    /**
     * Obtenir tous les logs d'audit
     *
     * Ce point de terminaison permet d'accéder à la liste des logs d'audit.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        // Paramètres
        $perPage = min(max((int)$request->input('per_page', 20), 1), 200);
        [$sortCol, $sortDir] = $this->parseSort($request->input('sort', '-created_at'));
        $from = $request->date('from');
        $to   = $request->date('to');
        $tz   = $request->input('tz', config('app.timezone'));

        $q = Activity::query()
        ->with('causer')
            // Filtres standards
            ->when($request->filled('log_name'),    fn($b) => $b->where('log_name', $request->string('log_name')))
            ->when($request->filled('event'),       function ($b) use ($request) {
                $events = (array)$request->input('event');
                $b->whereIn('event', $events);
            })
            ->when($request->filled('subject_type'),fn($b) => $b->where('subject_type', $request->string('subject_type')))
            ->when($request->filled('subject_id'),  fn($b) => $b->where('subject_id', $request->string('subject_id')))
            ->when($request->filled('causer_type'), fn($b) => $b->where('causer_type', $request->string('causer_type')))
            ->when($request->filled('causer_id'),   fn($b) => $b->where('causer_id', $request->string('causer_id')))
            // Date range (inclusif)
            ->when($from || $to, function ($b) use ($from, $to, $tz) {
                $start = $from ? Carbon::parse($from, $tz)->startOfDay()->utc() : Carbon::minValue();
                $end   = $to   ? Carbon::parse($to,   $tz)->endOfDay()->utc()   : Carbon::now()->endOfDay();
                $b->whereBetween('created_at', [$start, $end]);
            })
            // Recherche full-text simple
            ->when($request->filled('q'), function ($b) use ($request) {
                $q = '%' . str_replace('%', '', $request->string('q')) . '%';
                $b->where(function ($b) use ($q) {
                    $b->where('description', 'like', $q)
                      ->orWhere('event', 'like', $q)
                      ->orWhere('log_name', 'like', $q)
                      // Quelques champs dans properties JSON
                      ->orWhere('properties->email', 'like', $q)
                      ->orWhere('properties->ip', 'like', $q)
                      ->orWhere('properties->user_agent', 'like', $q)
                      ->orWhere('properties->module', 'like', $q)
                      ->orWhere('properties->model', 'like', $q);
                });
            })
            ->orderBy($sortCol, $sortDir);

        $page = $q->paginate($perPage);

        return ActivityResource::collection($page)
            ->additional([
                'meta' => [
                    'sort'    => [$sortCol, $sortDir],
                    'filters' => $request->only([
                        'log_name','event','subject_type','subject_id','causer_type','causer_id','from','to','q'
                    ]),
                ]
            ]);
    }

    // GET /api/audit/logs/{id}
    /**
     * Obtenir un log d'audit
     *
     * Ce point de terminaison permet d'accéder à un log d'audit spécifique.
     *
     * @authenticated
     */
    public function show($id)
    {
        $activity = Activity::query()->findOrFail($id);
        return new ActivityResource($activity);
    }

    // GET /api/audit/logs/stats
    /**
     * Obtenir les statistiques des logs d'audit
     *
     * Ce point de terminaison permet d'accéder aux statistiques des logs d'audit.
     *
     * @authenticated
     */
    public function stats(Request $request)
    {
        $base = $this->baseFilteredQuery($request);

        $byEvent = (clone $base)
            ->select('event', DB::raw('COUNT(*) as count'))
            ->groupBy('event')
            ->orderByDesc('count')
            ->get();

        $byLog = (clone $base)
            ->select('log_name', DB::raw('COUNT(*) as count'))
            ->groupBy('log_name')
            ->orderByDesc('count')
            ->get();

        $tz = $request->input('tz', config('app.timezone'));
        $timeseries = (clone $base)
            ->selectRaw("DATE_FORMAT(CONVERT_TZ(created_at,'+00:00', ?), '%Y-%m-%d') as day", [$this->tzToOffset($tz)])
            ->selectRaw('COUNT(*) as count')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return response()->json([
            'by_event'     => $byEvent,
            'by_log_name'  => $byLog,
            'timeseries'   => $timeseries,
        ]);
    }

    // Helpers
    private function baseFilteredQuery(Request $request)
    {
        $dummy = new Request($request->all());
        // même logique de filtre que index(), sans tri/pagination
        $ctrl = $this; // juste pour reuse
        $q = Activity::query()
            ->when($dummy->filled('log_name'),    fn($b) => $b->where('log_name', $dummy->string('log_name')))
            ->when($dummy->filled('event'),       fn($b) => $b->whereIn('event', (array)$dummy->input('event')))
            ->when($dummy->filled('subject_type'),fn($b) => $b->where('subject_type', $dummy->string('subject_type')))
            ->when($dummy->filled('subject_id'),  fn($b) => $b->where('subject_id', $dummy->string('subject_id')))
            ->when($dummy->filled('causer_type'), fn($b) => $b->where('causer_type', $dummy->string('causer_type')))
            ->when($dummy->filled('causer_id'),   fn($b) => $b->where('causer_id', $dummy->string('causer_id')))
            ->when($dummy->filled('from') || $dummy->filled('to'), function ($b) use ($dummy) {
                $tz = $dummy->input('tz', config('app.timezone'));
                $start = $dummy->filled('from')
                    ? Carbon::parse($dummy->date('from'), $tz)->startOfDay()->utc()
                    : Carbon::minValue();
                $end = $dummy->filled('to')
                    ? Carbon::parse($dummy->date('to'), $tz)->endOfDay()->utc()
                    : Carbon::now()->endOfDay();
                $b->whereBetween('created_at', [$start, $end]);
            })
            ->when($dummy->filled('q'), function ($b) use ($dummy) {
                $q = '%' . str_replace('%', '', $dummy->string('q')) . '%';
                $b->where(function ($b) use ($q) {
                    $b->where('description', 'like', $q)
                      ->orWhere('event', 'like', $q)
                      ->orWhere('log_name', 'like', $q)
                      ->orWhere('properties->email', 'like', $q)
                      ->orWhere('properties->ip', 'like', $q)
                      ->orWhere('properties->user_agent', 'like', $q)
                      ->orWhere('properties->module', 'like', $q)
                      ->orWhere('properties->model', 'like', $q);
                });
            });

        return $q;
    }

    private function parseSort(string $sort): array
    {
        $dir = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $col = ltrim($sort, '+-');
        $allowed = ['created_at','event','log_name','id'];
        if (!in_array($col, $allowed, true)) $col = 'created_at';
        return [$col, $dir];
    }

    // conversion simple tz -> offset MySQL (si besoin)
    private function tzToOffset(string $tz): string
    {
        try {
            $dt = Carbon::now($tz);
            $offset = $dt->format('P'); // e.g. +01:00
            return $offset;
        } catch (\Throwable $e) {
            return '+00:00';
        }
    }
}
