<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de réunion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 5px auto;
            padding: 0px;
            box-sizing: border-box;
        }

        .header,
        .footer,
        .content {
            width: 100%;
        }

        p {
            margin: 0 0 1em 0;
            line-height: 1.6;
        }

        @page {
            margin: 24mm 18mm 24mm 18mm;
        }

        h1,
        h2,
        h3 {
            margin: 0 0 6px;
        }

        .muted {
            color: #777;
        }

        .mb-1 {
            margin-bottom: 4px;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .mb-3 {
            margin-bottom: 12px;
        }

        .mb-4 {
            margin-bottom: 16px;
        }

        .section {
            page-break-inside: avoid;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #f7f9fc;
            text-align: left;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-success {
            background: #d4edda;
            color: #1f6b3b;
        }

        .badge-secondary {
            background: #e9ecef;
            color: #495057;
        }

        .small {
            font-size: 11px;
        }

        .chip {
            display: inline-block;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 2px 8px;
            margin: 2px 4px 0 0;
        }

        .box {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 10px;
        }

        .no-border td,
        .no-border th {
            border: none;
        }
    </style>
</head>

<body>

    <header class="header">
        @php
        // Encodage Base64 d'une image du dossier public
        $b64 = function (string $relPath): string {
        $path = public_path($relPath);
        if (!is_file($path)) return '';
        $mime = function_exists('mime_content_type') ? mime_content_type($path) : 'image/png';
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        };

        $logoSrc = $b64('images/innov2b1.png');
        $icons = ['images/human1.png','images/interup1.png','images/grille1.png','images/wifi1.png'];
        $iconStyle = 'height: 24px; margin-left: 8px;';
        $taglineStyle = 'font-size: 11px; font-weight: bold; line-height: 1.4; margin: 0;';
        @endphp

        <table style="width: 100%; border-collapse: collapse; vertical-align: top;">
            <tbody>
                <tr>
                    <td style="width: 60%; padding: 0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 130px; vertical-align: middle; white-space: nowrap;">
                                    @if($logoSrc !== '')
                                    <img src="{{ $logoSrc }}" alt="Logo" style="width:120px;">
                                    @endif
                                </td>
                                <td style="vertical-align: middle; padding-left: 30px; padding-right: 30px;">
                                    <p style="{{ $taglineStyle }}">
                                        Energie électrique, Télécoms<br>
                                        Forage et adduction d'eau<br>
                                        BTP et Formation
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <td style="width: 40%; text-align: right; padding: 0;">
                        <div style="margin-bottom: 15px;">
                            @foreach ($icons as $icon)
                            @php $src = $b64($icon); @endphp
                            @if($src !== '')
                            <img src="{{ $src }}" alt="Icon" style="{{ $iconStyle }}">
                            @endif
                            @endforeach
                        </div>
                        <p style="font-size: 12px; margin: 0;">
                            Abomey-Calavi, le {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('D MMMM YYYY') }}
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- <div style="margin-top: 30px;">
        <p style="font-size: 12px; margin: 0;"><strong>N° :</strong> /24/INOV'2B/Pr/AD/SAF/RH-AJ/SA</p>
    </div> --}}
    </header>

    <!-- En-tête -->
    <div class="section">
        <h1>Rapport de réunion</h1>
        <div class="small muted">Généré le {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <!-- Informations générales -->
    <div class="section">
        <h2>Informations générales</h2>
        <table class="no-border">
            <tr>
                <td><strong>Titre :</strong> {{ $general['title'] ?? '-' }}</td>
                <td><strong>Type :</strong> {{ $general['type'] ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Objet :</strong> {{ $general['subject'] ?? '-' }}</td>
                <td><strong>Lieu :</strong> {{ $general['location'] ?? '-' }}</td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>Statut :</strong>
                    @if(!empty($general['is_published']))
                    <span class="badge badge-success">Publié</span>
                    @else
                    <span class="badge badge-secondary">Non publié</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Description de l'évènement -->
    @if(!empty($general['description']))
    <div class="section">
        <h2>Description de l’évènement</h2>
        <div class="box">{!! $general['description'] !!}</div>
    </div>
    @endif

    <!-- Horaire effectif -->
    @if(!empty($actualSchedule))
    <div class="section">
        <h2>Date & heure de la séance</h2>
        @php
        $mode = $actualSchedule['schedule_option'] ?? 'single_dates';
        $dates = $actualSchedule['dates'] ?? [];
        @endphp

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date début</th>
                    <th>Heure début</th>
                    <th>Heure fin (début)</th>
                    <th>Date fin</th>
                    <th>Heure début (fin)</th>
                    <th>Heure fin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dates as $i => $slot)
                @php
                $s = $slot['start'] ?? [];
                $e = $slot['end'] ?? [];
                @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $s['date'] ?? '-' }}</td>
                    <td>{{ $s['start_time'] ?? '-' }}</td>
                    <td>{{ $s['end_time'] ?? '-' }}</td>
                    <td>{{ $e['date'] ?? '-' }}</td>
                    <td>{{ $e['start_time'] ?? '-' }}</td>
                    <td>{{ $e['end_time'] ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="muted">Aucun horaire renseigné.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <!-- <div class="small muted">Mode : {{ $mode === 'periods' ? 'Périodes' : 'Date & Heure' }}</div> -->
    </div>
    @endif

    <!-- Liste de présence -->
    <div class="section">
        <h2>Liste de présence</h2>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Entreprise</th>
                    <th>Type</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendance as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $p['name'] ?? '—' }}</td>
                    <td>{{ $p['email'] ?? '—' }}</td>
                    <td>{{ $p['company'] ?? '—' }}</td>
                    <td>
                        @if(($p['type'] ?? '') === 'Interne')
                        Interne
                        @elseif(($p['type'] ?? '') === 'Externe')
                        Externe
                        @else
                        —
                        @endif
                    </td>
                    <td>{{ ucfirst($p['status'] ?? '—') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="muted">Aucun participant prévu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if(!empty($extraParticipants))
        <h3 style="margin-top: 20px;">Nouveaux participants</h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Fonction</th>
                    <th>Entreprise</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($extraParticipants as $i => $ep)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $ep['nom'] ?? '—' }}</td>
                    <td>{{ $ep['phone'] ?? '—' }}</td>
                    <td>{{ $ep['email'] ?? '—' }}</td>
                    <td>{{ $ep['fonction'] ?? '—' }}</td>
                    <td>{{ $ep['enterprise'] ?? '—' }}</td>
                    <td>{{ ucfirst($ep['status'] ?? '—') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>



    <!-- Points abordés -->
    <div class="section">
        <h2>Points abordés</h2>
        @forelse($discussionPoints as $k => $pt)
        <div class="mb-3">
            <h3 class="mb-1">{{ ($pt['point'] ?? '-') }}</h3>
            <div class="box">{!! $pt['notes'] ?? '<span class="muted">Aucune note.</span>' !!}</div>
        </div>
        @empty
        <div class="muted">Aucun point discuté.</div>
        @endforelse
    </div>

    <!-- Actions à mener -->
    <div class="section">
        <h2>Actions à mener</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Action</th>
                    <th>Responsable</th>
                    <th>Email</th>
                    <th>Échéance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($actions as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a['action'] ?? '—' }}</td>
                    <td>{{ $a['assignee_name'] ?? ($a['assignee_uuid'] ?? '—') }}</td>
                    <td>{{ $a['assignee_email'] ?? '—' }}</td>
                    <td>{{ $a['due_date'] ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="muted">Aucune action définie.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Signatures -->
    <div class="section" style="margin-top: 70px;">
        <p style="text-align: center;">Ont signé,</p>
        <table style="width: 100%; border-collapse: collapse; text-align: center;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <p><strong>Rapporteur</strong></p>
                    <div style="height: 60px; border-bottom: 1px solid #000; margin: 20px 40px;"></div>
                    <p>{{ $general['reporter'] ?? '—' }}</p>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <p><strong>Animateur/Président</strong></p>
                    <div style="height: 60px; border-bottom: 1px solid #000; margin: 20px 40px;"></div>
                    <p>{{ $general['moderator'] ?? '—' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <footer style="position: fixed; bottom: 0; left: 0; width: 100%; color: white; padding: 15px 0px; font-size: 10px; box-sizing: border-box;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; text-align: left; vertical-align: middle; line-height: 1.4; background-color: #0056b3; color: white;">
                    +229 97 00 00 93 / 69 66 54 78 / 21 60 38 80<br>
                    contact@inov2b.com
                </td>

                <td style="width: 50%; text-align: right; vertical-align: middle; line-height: 1.4; color: #000000;">
                    RCCM RB/ABC/1BB/2319 &nbsp; • &nbsp; IFU 3201810370598<br>
                    Abomey-Calavi qtier Arconville, Parcelle 416A lot 22 Maison ALEMOU
                </td>
            </tr>
        </table>
    </footer>

</body>

</html>