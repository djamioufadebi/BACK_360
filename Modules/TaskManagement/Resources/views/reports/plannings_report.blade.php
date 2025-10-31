@extends('pdf.Layout.master')

@section('pdf-title', 'Rapport de Plannings et Tâches - INOV\'2B')

@push('pdf-styles')
<style>
    /* Styles spécifiques pour le rapport de planning */
    main .report-section {
        margin-bottom: 25px;
        page-break-inside: avoid; /* Évite de couper une section en deux pages */
    }
    main h1, main h2, main h3, main h4 {
        color: #0056b3;
    }
    main h1 { font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
    main h2 { font-size: 14px; color: #007bff; }

    main table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 9px;
    }
    main th, main td {
        border: 1px solid #dee2e6;
        padding: 3px; 
        text-align: left;
    }
    main th {
        background-color: #f0f8ff;
        color: #0056b3;
        font-weight: bold;
    }
    
    /* Couleurs pour les statuts des tâches */
    main .status-Terminé, main .status-Completed { background-color: #d4edda; color: #155724; }
    main .status-En_cours { background-color: #fff3cd; color: #856404; }
    main .status-En_retard { background-color: #f8d7da; color: #721c24; }
    main .status-À_faire, main .status-Pending { background-color: #e2e6ea; color: #383d41; }

    main .score-box {
        background-color: #0056b3;
        color: #fff;
        padding: 10px;
        margin-top: 20px;
        font-size: 11px;
        font-weight: bold;
        text-align: center;
    }
    main .observation-box {
        background-color: #e7f0fa;
        border: 1px solid #b8daff;
        padding: 10px;
        margin-top: 15px;
        font-size: 10px;
    }
    main .note {
        font-style: italic;
        color: #777;
        margin-top: 5px;
    }
    main .page-break {
        page-break-after: always; 
    }
</style>
@endpush

@section('pdf-content')


    <h1 style="text-align: center; padding-top: 30px;">Rapport de plannings et tâches
        @if (isset($filters['start_date']) && isset($filters['end_date']))
            de la période du {{ $filters['start_date'] }} au {{ $filters['end_date'] }}
        @endif
    </h1>

    @forelse ($plannings as $planning)
        <div class="report-section">
            <h2>Planning : {{ $planning->name }}</h2>
            <p class="note">Période du planning : {{ $planning->start_date?->format('d/m/Y') }} au {{ $planning->end_date?->format('d/m/Y') }}</p>
            <p class="note">Description : {{ $planning->description ?? 'N/A' }}</p>

            @forelse ($planning->sections as $section)
                <h3>Section : {{ $section->name }}</h3>

                @if (($filters['report_type'] ?? 'detailed') === 'detailed')
                    <h4>Tâches :</h4>
                    <table>
                        <thead>
                            <tr>
                                <th style="width:30%;">Tâches</th>
                                <th style="width:12%;">Poids</th>
                                <th style="width:12%;">Statut</th>
                                <th style="width:12%;">Dt. limite</th>
                                <th style="width:12%;">Priorité</th>
                                <th style="width:12%;">Assignés</th>
                                <th style="width:12%;">Obs.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($section->tasks as $task)
                                <tr class="status-{{ str_replace(' ', '_', ucfirst($task->status)) }}">
                                    <td>{{ $task->name }}</td>
                                    <td>{{ $task->weight }} %</td>
                                    <td>{{($task->status=="completed")?'Terminée':'En cours' }}</td>
                                    <td>{{ $task->due_on?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $task->priority == 'low' ? 'Faible' : ($task->priority == 'medium' ? 'Moyen' : ($task->priority == 'high' ? 'Élevée' : 'Urgente')) }}</td>
                                    <td>
                                        @forelse ($task->assignees as $assignee)
                                            {{ $assignee->employee->first_name ?? $assignee->first_name }} {{ $assignee->employee->last_name ?? $assignee->last_name }}{{ !$loop->last ? ', ' : '' }}
                                        @empty
                                           -
                                        @endforelse
                                    </td>
                                    <td>{{ $task->observation ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">Aucune tâche trouvée pour cette section selon les critères.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else 
                    <h4>Résumé des tâches :</h4>
                    <ul>
                        @foreach ($section->tasks as $task)
                            <li>[{{ $task->status }}] {{ $task->name }} - Échéance: {{ $task->due_on?->format('d/m/Y') ?? 'N/A' }} - Priorité: {{ $task->priority }} - Poids: {{ $task->weight }}%</li>
                        @endforeach
                    </ul>
                @endif
                
                {{-- <div class="page-break"></div> --}}

            @empty
                <p class="note">Aucune section trouvée pour ce planning selon les critères.</p>
            @endforelse
        </div>

    @empty
        <p>Aucun planning trouvé selon les critères spécifiés.</p>
    @endforelse

    <hr style="margin-top: 20px; margin-bottom: 20px; border: 1px solid #dee2e6;">

    @php
        $executionScore = $plannings->sum(function($planning) {
            return $planning->sections->sum(function($section) {
                return $section->tasks->avg(fn($task) => $task->status === 'completed' ? 100 : 0);
            });
        }) / $plannings->count();

        $appreciation = 'Faible';
        if ($executionScore >= 80) $appreciation = 'Excellent';
        elseif ($executionScore >= 60) $appreciation = 'Bon';
        elseif ($executionScore >= 40) $appreciation = 'Moyen';

    @endphp

    <div class="score-box">
        <strong>Score d'exécution : {{ round($executionScore, 2) }}%</strong>
        <br>
        <strong>Appréciation : {{ $appreciation }}</strong>
    </div>

    <div class="observation-box">
        <strong>Observation globale :</strong>
        <p>
            Ce rapport présente un aperçu des plannings et tâches pour la période sélectionnée.
            Veuillez noter que le score d'exécution est une moyenne simplifiée et devrait être affiné avec une logique métier plus robuste.
        </p>
    </div>
@endsection