<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Plannings et Tâches - INOV'2B</title>
    <style>
        /* CSS global pour le style du rapport INOV'2B */
        body {
            font-family: 'DejaVu Sans', sans-serif; /* Pour supporter les caractères spéciaux en PDF */
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0056b3; /* Couleur de la marque INOV'2B */
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            color: #0056b3;
            margin: 0;
        }
        .header p {
            font-size: 12px;
            color: #666;
            margin: 5px 0 0;
        }
        .report-info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .report-info div {
            flex: 1;
        }
        .report-info strong {
            color: #0056b3;
        }
        .filters {
            margin-bottom: 20px;
            border: 1px dashed #ced4da;
            padding: 10px;
            border-radius: 5px;
            font-size: 9px;
            background-color: #f0f8ff;
        }
        .filters strong {
            color: #0056b3;
        }
        h2 {
            font-size: 16px;
            color: #0056b3;
            border-bottom: 1px solid #0056b3;
            padding-bottom: 5px;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        h3 {
            font-size: 14px;
            color: #007bff; /* Une couleur secondaire pour les sections */
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .planning-card, .section-card, .task-card {
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .planning-card strong, .section-card strong, .task-card strong {
            color: #0056b3;
        }
        .task-card {
            border-left: 3px solid #007bff;
            margin-left: 10px;
            padding-left: 15px;
            position: relative;
        }
        .task-card.status-completed { border-left-color: #28a745; } /* Vert */
        .task-card.status-in_progress { border-left-color: #ffc107; } /* Jaune */
        .task-card.status-pending { border-left-color: #6c757d; } /* Gris */
        .task-card.status-archived { border-left-color: #dc3545; } /* Rouge */


        .task-meta {
            font-size: 8px;
            color: #666;
            margin-top: 5px;
        }
        .task-meta span {
            margin-right: 10px;
        }
        .task-description {
            margin-top: 5px;
            font-style: italic;
            color: #555;
            font-size: 9px;
        }
        .subtasks-list, .comments-list, .tags-list {
            margin-left: 15px;
            margin-top: 5px;
            font-size: 8px;
        }
        .subtasks-list ul, .comments-list ul, .tags-list ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        .subtasks-list li, .comments-list li, .tags-list li {
            margin-bottom: 3px;
            background-color: #f0f0f0;
            padding: 3px 5px;
            border-radius: 3px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e9ecef;
            font-size: 8px;
            color: #888;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/inov2b_logo.png') }}" alt="INOV'2B Logo">
        <h1>{{ $title }}</h1>
        <p>Généré le: {{ $date }}</p>
    </div>

    <div class="report-info">
        <div>
            <strong>Période du rapport:</strong> 
            {{ $filters['start_date'] ?? 'N/A' }} au {{ $filters['end_date'] ?? 'N/A' }}
        </div>
        <div>
            <strong>Type de rapport:</strong> {{ ucfirst($filters['report_type'] ?? 'Détaillé') }}
        </div>
        <div>
            <strong>Généré par:</strong> {{ auth()->user()->full_name ?? 'Système' }}
        </div>
    </div>

    @if (!empty(array_filter($filters)))
        <div class="filters">
            <strong>Filtres Appliqués:</strong>
            <ul>
                @foreach ($filters as $key => $value)
                    @if ($value && !is_bool($value))
                        <li><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> 
                            @if (is_array($value))
                                {{ implode(', ', $value) }}
                            @else
                                {{ $value }}
                            @endif
                        </li>
                    @elseif (is_bool($value))
                         <li><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value ? 'Oui' : 'Non' }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    @forelse ($plannings as $planning)
        <div class="planning-card">
            <h2>Planning: {{ $planning->name }}</h2>
            <p><strong>Description:</strong> {{ $planning->description ?? 'N/A' }}</p>
            <p><strong>Période:</strong> {{ $planning->start_date?->format('d/m/Y') }} au {{ $planning->end_date?->format('d/m/Y') }}</p>
            <p><strong>Créé par:</strong> {{ $planning->creator->full_name ?? 'N/A' }} le {{ $planning->created_at?->format('d/m/Y H:i') }}</p>
        </div>

        @forelse ($planning->sections as $section)
            <div class="section-card">
                <h3>Section: {{ $section->name }}</h3>
                <p><strong>Description:</strong> {{ $section->description ?? 'N/A' }}</p>
                <p><strong>Priorité de la section:</strong> {{ ucfirst($section->priority ?? 'N/A') }}</p>
            </div>

            @forelse ($section->tasks as $task)
                <div class="task-card status-{{ $task->status }}">
                    <h4>Tâche: {{ $task->name }}</h4>
                    <div class="task-meta">
                        <span><strong>Statut:</strong> {{ ucfirst($task->status) }}</span>
                        <span><strong>Priorité:</strong> {{ ucfirst($task->priority ?? 'N/A') }}</span>
                        <span><strong>Échéance:</strong> {{ $task->due_on?->format('d/m/Y') ?? 'N/A' }}</span>
                        <span><strong>Assignés:</strong> 
                            @forelse ($task->assignees as $assignee)
                                {{ $assignee->employee->full_name ?? $assignee->full_name }}{{ !$loop->last ? ', ' : '' }}
                            @empty
                                Aucun
                            @endforelse
                        </span>
                    </div>
                    @if ($task->description)
                        <p class="task-description"><strong>Description:</strong> {{ $task->description }}</p>
                    @endif

                    @if ($task->taskTags->isNotEmpty())
                        <div class="tags-list">
                            <strong>Tags:</strong>
                            <ul>
                                @foreach ($task->taskTags as $tag)
                                    <li>{{ $tag->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (($filters['include_subtasks'] ?? true) && $task->subtasks->isNotEmpty())
                        <div class="subtasks-list">
                            <strong>Sous-tâches:</strong>
                            <ul>
                                @foreach ($task->subtasks as $subtask)
                                    <li>[{{ ucfirst($subtask->status) }}] {{ $subtask->name }} (Échéance: {{ $subtask->due_on?->format('d/m/Y') ?? 'N/A' }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (($filters['include_comments'] ?? false) && $task->comments->isNotEmpty())
                        <div class="comments-list">
                            <strong>Commentaires:</strong>
                            <ul>
                                @foreach ($task->comments as $comment)
                                    <li><strong>{{ $comment->creator->full_name ?? 'N/A' }}:</strong> {{ $comment->comment }} ({{ $comment->created_at?->format('d/m/Y H:i') }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (($filters['include_blocking_dependencies'] ?? false) && ($task->blockingTasks->isNotEmpty() || $task->blockedTasks->isNotEmpty()))
                        <div class="dependencies-list">
                            @if ($task->blockingTasks->isNotEmpty())
                                <strong>Bloque les tâches:</strong>
                                <ul>
                                    @foreach ($task->blockingTasks as $blockedTask)
                                        <li>{{ $blockedTask->name }} (Statut: {{ ucfirst($blockedTask->status) }})</li>
                                    @endforeach
                                </ul>
                            @endif
                            @if ($task->blockedTasks->isNotEmpty())
                                <strong>Bloquée par les tâches:</strong>
                                <ul>
                                    @foreach ($task->blockedTasks as $blockingTask)
                                        <li>{{ $blockingTask->name }} (Statut: {{ ucfirst($blockingTask->status) }})</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                </div>
            @empty
                <p style="margin-left: 20px; font-style: italic;">Aucune tâche trouvée pour cette section selon les critères.</p>
            @endforelse
        @empty
            <p style="margin-left: 10px; font-style: italic;">Aucune section trouvée pour ce planning selon les critères.</p>
        @endforelse

        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @empty
        <p>Aucun planning trouvé selon les critères spécifiés.</p>
    @endforelse

    <div class="footer">
        © {{ date('Y') }} INOV'2B. Tous droits réservés.
    </div>
</body>
</html>