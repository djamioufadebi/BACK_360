{{-- @extends('pdf.Layout.master')

@section('pdf-title', 'Rapport de Plannings et Tâches - INOV\'2B')

@push('pdf-styles')
<style>
    main .report-section { margin-bottom: 25px; page-break-inside: avoid; }
    main h1, main h2, main h3, main h4 { color:#0056b3; }
    main h1 { font-size:16px; border-bottom:1px solid #eee; padding-bottom:5px; }
    main h2 { font-size:14px; color:#007bff; }

    main table { width:100%; border-collapse:collapse; margin-top:10px; font-size:9px; }
    main th, main td { border:1px solid #dee2e6; padding:6px; text-align:left; }
    main th { background:#f0f8ff; color:#0056b3; font-weight:bold; }

    .status-completed, .status-Terminé, .status-Completed   { background:#d4edda; color:#155724; }
    .status-in_progress, .status-En_cours                   { background:#fff3cd; color:#856404; }
    .status-overdue, .status-En_retard                      { background:#f8d7da; color:#721c24; }
    .status-pending, .status-À_faire, .status-Pending       { background:#e2e6ea; color:#383d41; }

    .score-box { background:#0056b3; color:#fff; padding:10px; margin-top:20px; font-size:11px; font-weight:bold; text-align:center; }
    .note { font-style:italic; color:#777; margin-top:5px; }
</style>
@endpush

@section('pdf-content')

    @php
        $statusClass = function ($status) {
            $s = strtolower(trim((string)$status));
            return match ($s) {
                'completed','terminée','terminee','done' => 'status-completed',
                'in_progress','en cours','en_cours'     => 'status-in_progress',
                'overdue','late','en retard','en_retard'=> 'status-overdue',
                'pending','todo','à faire','a_faire'    => 'status-pending',
                default                                  => ''
            };
        };

        $statusLabel = function ($status) {
            $s = strtolower(trim((string)$status));
            return match ($s) {
                'assigned' => 'En cours',
                'completed','terminée','terminee','done' => 'Terminée',
                'in_progress','en cours','en_cours'     => 'En cours',
                'overdue','late','en retard','en_retard'=> 'En retard',
                'pending','todo','à faire','a_faire'    => 'À faire',
                default                                  => ucfirst($status ?? '-')
            };
        };

        $fmt = fn ($date) => $date ? \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') : '-';
    @endphp

    <h1 style="text-align:center; padding-top:30px;">
        Détail du planning : {{ $planning->name ?? '—' }}
    </h1>
    <p class="note" style="text-align:center;">
        Période : {{ $fmt($planning->start_date) }} au {{ $fmt($planning->end_date) }}
        @if(!empty($planning->description))
            <br> Description : {{ $planning->description }}
        @endif
    </p>
    @forelse ($planning->sections as $section)
        <div class="report-section">
            <h2>Section : {{ $section->name ?? '—' }}</h2>

            @php
                $parentTasks = $section->tasks ?? collect(); 
            @endphp

            @if($parentTasks->isEmpty())
                <p class="note">Aucune tâche pour cette section.</p>
            @else
                @foreach ($parentTasks as $task)
                    <h3 style="margin-top:10px;">
                        Tâche : {{ $task->name ?? '—' }}
                        @if(!empty($task->priority))
                            <span style="font-size:10px; color:#666;">(Priorité : {{ ucfirst($task->priority) }})</span>
                        @endif
                    </h3>

                    @if (($filters['report_type'] ?? 'detailed') === 'detailed')
                        <table>
                            <thead>
                            <tr>
                                <th style="width:28%;">Sous-tâches</th>
                                <th style="width:8%;">Poids</th>
                                <th style="width:12%;">Statut</th>
                                <th style="width:13%;">Échéance</th>
                                <th style="width:10%;">Priorité</th>
                                <th style="width:19%;">Assignés</th>
                                <th style="width:10%;">Observation</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $subs = collect($task->subtasks);
                            @endphp

                            @if($subs->isEmpty())
                                <tr class="{{ $statusClass($task->status) }}">
                                    <td>{{ $task->name ?? '—' }}</td>
                                    <td>{{ is_numeric($task->weight ?? null) ? ($task->weight + 0) . ' %' : '-' }}</td>
                                    <td>{{ $statusLabel($task->status) }}</td>
                                    <td>{{ $fmt($task->due_on ?? $task->due_date ?? null) }}</td>
                                    <td>{{ ucfirst($task->priority ?? '-') }}</td>
                                    <td>
                                        @if(!empty($task->assignees))
                                            @foreach ($task->assignees as $assignee)
                                                {{ $assignee->employee->first_name ?? $assignee->first_name ?? '' }}
                                                {{ $assignee->employee->last_name ?? $assignee->last_name ?? '' }}@if(!$loop->last), @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $task->observation ?? '-' }}</td>
                                </tr>
                            @else
                                <tr class="{{ $statusClass($task->status) }}">
                                    <td><strong>{{ $task->name ?? '—' }}</strong></td>
                                    <td>{{ is_numeric($task->weight ?? null) ? ($task->weight + 0) . ' %' : '-' }}</td>
                                    <td>{{ $statusLabel($task->status) }}</td>
                                    <td>{{ $fmt($task->due_on ?? $task->due_date ?? null) }}</td>
                                    <td>{{ ucfirst($task->priority ?? '-') }}</td>
                                    <td>
                                        @if(!empty($task->assignees))
                                            @foreach ($task->assignees as $assignee)
                                                {{ $assignee->employee->first_name ?? $assignee->first_name ?? '' }}
                                                {{ $assignee->employee->last_name ?? $assignee->last_name ?? '' }}@if(!$loop->last), @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $task->observation ?? '-' }}</td>
                                </tr>

                                @foreach ($subs as $sub)
                                    <tr class="{{ $statusClass($sub->status) }}">
                                        <td>— {{ $sub->name ?? '—' }}</td>
                                        <td>{{ is_numeric($sub->weight ?? null) ? ($sub->weight + 0) . ' %' : '-' }}</td>
                                        <td>{{ $statusLabel($sub->status) }}</td>
                                        <td>{{ $fmt($sub->due_on ?? $sub->due_date ?? null) }}</td>
                                        <td>{{ ucfirst($sub->priority ?? ($task->priority ?? '-')) }}</td>
                                        <td>
                                            @if(!empty($sub->assignees))
                                                @foreach ($sub->assignees as $assignee)
                                                    {{ $assignee->employee->first_name ?? $assignee->first_name ?? '' }}
                                                    {{ $assignee->employee->last_name ?? $assignee->last_name ?? '' }}@if(!$loop->last), @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $sub->observation ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    @else
                        <h4>Résumé :</h4>
                        <ul>
                            @php $subs = collect($task->subtasks); @endphp
                            @if($subs->isEmpty())
                                <li>
                                    [{{ $statusLabel($task->status) }}]
                                    {{ $task->name ?? '—' }} —
                                    Échéance : {{ $fmt($task->due_on ?? $task->due_date ?? null) }} —
                                    Priorité : {{ ucfirst($task->priority ?? '-') }} —
                                    Poids : {{ is_numeric($task->weight ?? null) ? ($task->weight + 0) . '%' : '-' }}
                                </li>
                            @else
                                <li>
                                    <strong>{{ $task->name ?? '—' }}</strong>
                                    ({{ $statusLabel($task->status) }}, {{ ucfirst($task->priority ?? '-') }})
                                </li>
                                @foreach ($subs as $sub)
                                    <li style="margin-left:14px;">
                                        [{{ $statusLabel($sub->status) }}]
                                        {{ $sub->name ?? '—' }} —
                                        Échéance : {{ $fmt($sub->due_on ?? $sub->due_date ?? null) }} —
                                        Priorité : {{ ucfirst($sub->priority ?? ($task->priority ?? '-')) }} —
                                        Poids : {{ is_numeric($sub->weight ?? null) ? ($sub->weight + 0) . '%' : '-' }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    @endif

                @endforeach
            @endif
        </div>
    @empty
        <p>Aucune section trouvée pour ce planning.</p>
    @endforelse

    <hr style="margin:20px 0; border:1px solid #dee2e6;">

    @php

        $executionScore = $planning->execution_rate ?? 0.0;

        $appreciation = 'Faible';
        if ($executionScore >= 80)      $appreciation = 'Excellent';
        elseif ($executionScore >= 60)  $appreciation = 'Bon';
        elseif ($executionScore >= 40)  $appreciation = 'Moyen';
    @endphp

    <div class="score-box">
        <strong>Taux d'achèvement : {{ number_format((float)$executionScore, 2, ',', ' ') }} %</strong><br>
        <strong>Appréciation : {{ $appreciation }}</strong>
    </div>
@endsection --}}

@extends('pdf.Layout.master')

@section('pdf-title', "Rapport de Plannings et Tâches - INOV'2B")

@push('pdf-styles')
<style>
    main .report-section { margin-bottom: 25px; page-break-inside: avoid; }
    main h1, main h2, main h3, main h4 { color:#0056b3; }
    main h1 { font-size:16px; border-bottom:1px solid #eee; padding-bottom:5px; }
    main h2 { font-size:14px; color:#007bff; }

    main table { width:100%; border-collapse:collapse; margin-top:10px; font-size:9px; }
    main th, main td { border:1px solid #dee2e6; padding:6px; text-align:left; }
    main th { background:#f0f8ff; color:#0056b3; font-weight:bold; }

    /* Statuts */
    .status-completed, .status-Terminé, .status-Completed   { background:#d4edda; color:#155724; }
    .status-in_progress, .status-En_cours                   { background:#fff3cd; color:#856404; }
    .status-overdue, .status-En_retard                      { background:#f8d7da; color:#721c24; }
    .status-pending, .status-À_faire, .status-Pending       { background:#e2e6ea; color:#383d41; }

    .score-box { background:#0056b3; color:#fff; padding:10px; margin-top:20px; font-size:11px; font-weight:bold; text-align:center; }
    .note { font-style:italic; color:#777; margin-top:5px; }
</style>
@endpush

@section('pdf-content')

    @php
        // Helpers
        $statusClass = function ($status) {
            $s = strtolower(trim((string)$status));
            return match ($s) {
                'completed','terminée','terminee','done' => 'status-completed',
                'in_progress','en cours','en_cours'     => 'status-in_progress',
                'overdue','late','en retard','en_retard'=> 'status-overdue',
                'pending','todo','à faire','a_faire'    => 'status-pending',
                default                                  => ''
            };
        };

        $statusLabel = function ($status) {
            $s = strtolower(trim((string)$status));
            return match ($s) {
                'assigned'                                => 'En cours',
                'completed','terminée','terminee','done'  => 'Terminée',
                'in_progress','en cours','en_cours'       => 'En cours',
                'overdue','late','en retard','en_retard'  => 'En retard',
                'pending','todo','à faire','a_faire'      => 'À faire',
                default                                    => ucfirst($status ?? '-')
            };
        };

        $fmt = fn ($date) => $date ? \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') : '-';

        // report_type optionnel (detailed|summary) ; défaut detailed
        $reportType = ($filters['report_type'] ?? 'detailed') === 'summary' ? 'summary' : 'detailed';
    @endphp

    {{-- En-tête Planning --}}
    <h1 style="text-align:center; padding-top:30px;">
        Détail du planning : {{ $planning->name ?? '—' }}
    </h1>
    <p class="note" style="text-align:center;">
        Période : {{ $fmt($planning->start_date) }} au {{ $fmt($planning->end_date) }}
        @if(!empty($planning->description))
            <br> Description : {{ $planning->description }}
        @endif
    </p>

    {{-- Sections & tâches (UNIQUEMENT les parents) --}}
    @forelse ($planning->sections as $section)
        <div class="report-section">
            <h2>Section : {{ $section->name ?? '—' }}</h2>

            @php
                // On s'attend à ce que $section->tasks contienne déjà UNIQUEMENT les tâches parent_id = null
                $tasks = collect($section->tasks);
            @endphp

            @if($tasks->isEmpty())
                <p class="note">Aucune tâche pour cette section.</p>
            @else
                @if ($reportType === 'detailed')
                    <table>
                        <thead>
                        <tr>
                            <th style="width:30%;">Tâche</th>
                            <th style="width:8%;">Poids</th>
                            <th style="width:12%;">Statut</th>
                            <th style="width:13%;">Échéance</th>
                            <th style="width:10%;">Priorité</th>
                            <th style="width:19%;">Assignés</th>
                            <th style="width:8%;">Obs.</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($tasks as $task)
                            <tr class="{{ $statusClass($task->status) }}">
                                <td><strong>{{ $task->name ?? '—' }}</strong></td>
                                <td>{{ is_numeric($task->weight ?? null) ? ($task->weight + 0) . ' %' : '-' }}</td>
                                <td>{{ $statusLabel($task->status) }}</td>
                                <td>{{ $fmt($task->due_on ?? $task->due_date ?? null) }}</td>
                                <td>{{ ucfirst($task->priority ?? '-') }}</td>
                                <td>
                                    @if(!empty($task->assignees))
                                        @foreach ($task->assignees as $assignee)
                                            {{ $assignee->employee->first_name ?? $assignee->first_name ?? '' }}
                                            {{ $assignee->employee->last_name ?? $assignee->last_name ?? '' }}@if(!$loop->last), @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $task->observation ?? '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    {{-- Résumé sans sous-tâches --}}
                    <h4>Résumé :</h4>
                    <ul>
                        @foreach ($tasks as $task)
                            <li>
                                [{{ $statusLabel($task->status) }}]
                                {{ $task->name ?? '—' }} —
                                Échéance : {{ $fmt($task->due_on ?? $task->due_date ?? null) }} —
                                Priorité : {{ ucfirst($task->priority ?? '-') }} —
                                Poids : {{ is_numeric($task->weight ?? null) ? ($task->weight + 0) . '%' : '-' }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>
    @empty
        <p>Aucune section trouvée pour ce planning.</p>
    @endforelse

    <hr style="margin:20px 0; border:1px solid #dee2e6;">

    @php
        $executionScore = (float)($planning->execution_rate ?? 0.0);
        $appreciation = 'Faible';
        if ($executionScore >= 80)      $appreciation = 'Excellent';
        elseif ($executionScore >= 60)  $appreciation = 'Bon';
        elseif ($executionScore >= 40)  $appreciation = 'Moyen';
    @endphp

    <div class="score-box">
        <strong>Taux d'achèvement : {{ number_format($executionScore, 2, ',', ' ') }} %</strong><br>
        <strong>Appréciation : {{ $appreciation }}</strong>
    </div>
@endsection






