@extends('pdf.layouts.master')

@section('title', 'Rapport de Plannings et Tâches - INOV\'2B')

@section('content')
    <h1>Rapport de la période : du {{ $filters['start_date'] ?? 'N/A' }} au {{ $filters['end_date'] ?? 'N/A' }}</h1>

    @forelse ($plannings as $planning)
        <div class="report-section">
            <h2>Planning : {{ $planning->name }}</h2>
            <p class="note">Période du planning : {{ $planning->start_date?->format('d/m/Y') }} au {{ $planning->end_date?->format('d/m/Y') }}</p>
            <p class="note">Description : {{ $planning->description ?? 'N/A' }}</p>

            @forelse ($planning->sections as $section)
                <h3>Section : {{ $section->name }}</h3>
                <p class="note">Description : {{ $section->description ?? 'N/A' }}</p>

                @if (($filters['report_type'] ?? 'detailed') === 'detailed')
                    <h4>Tâches de la section {{ $section->name }} :</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Tâches</th>
                                <th>État</th>
                                <th>Date limite</th>
                                <th>Assignés</th>
                                <th>Observation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($section->tasks as $task)
                                <tr class="status-{{ str_replace(' ', '_', ucfirst($task->status)) }}">
                                    <td>{{ $task->name }}</td>
                                    <td>{{ ucfirst($task->status) }}</td>
                                    <td>{{ $task->due_on?->format('d/m/Y') ?? 'N/A' }}</td>
                                    <td>
                                        @forelse ($task->assignees as $assignee)
                                            {{ $assignee->employee->full_name ?? $assignee->full_name }}{{ !$loop->last ? ', ' : '' }}
                                        @empty
                                            N/A
                                        @endforelse
                                    </td>
                                    <td>{{ $task->observation ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">Aucune tâche trouvée pour cette section selon les critères.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else {{-- report_type === 'summary' --}}
                    {{-- Vous pouvez avoir un affichage plus concis ici pour le mode résumé --}}
                    <h4>Résumé des tâches de la section {{ $section->name }} :</h4>
                    <ul>
                        @foreach ($section->tasks as $task)
                            <li>[{{ ucfirst($task->status) }}] {{ $task->name }} - Échéance: {{ $task->due_on?->format('d/m/Y') ?? 'N/A' }}</li>
                        @endforeach
                    </ul>
                @endif
                
                {{-- Si vous voulez un saut de page après chaque section très longue, vous pouvez l'ajouter ici --}}
                {{-- <div class="page-break"></div> --}}

            @empty
                <p class="note">Aucune section trouvée pour ce planning selon les critères.</p>
            @endforelse
        </div>

        @if (!$loop->last)
            {{-- Ajoutez une page-break entre les plannings si souhaité --}}
            <div class="page-break"></div>
        @endif
    @empty
        <p>Aucun planning trouvé selon les critères spécifiés.</p>
    @endforelse

    {{-- Score d'exécution et Appréciation --}}
    {{-- Vous devrez calculer ces valeurs dans le ReportService et les passer à la vue --}}
    {{-- Pour l'exemple, j'utilise des valeurs statiques --}}
    @php
        $executionScore = $plannings->sum(function($planning) {
            return $planning->sections->sum(function($section) {
                return $section->tasks->avg(fn($task) => $task->status === 'completed' ? 100 : 0);
            });
        }) / $plannings->count(); // Calcul très simplifié, à adapter

        $appreciation = 'Faible'; // Logique à implémenter
        if ($executionScore >= 80) $appreciation = 'Excellent';
        elseif ($executionScore >= 60) $appreciation = 'Bon';
        elseif ($executionScore >= 40) $appreciation = 'Moyen';

    @endphp

    <div class="score-box">
        Score d'exécution : {{ round($executionScore, 2) }}% // Appréciation : {{ $appreciation }}
    </div>

    <div class="observation-box">
        <strong>Observation globale :</strong>
        <p>
            {{-- Mettez ici une observation générale générée ou passée par le service --}}
            Ce rapport présente un aperçu des plannings et tâches pour la période sélectionnée.
            Veuillez noter que le score d'exécution est une moyenne simplifiée et devrait être affiné avec une logique métier plus robuste.
        </p>
    </div>
@endsection