<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport de réunion</title>
    <style>
        /* ==== Boîte de page (Dompdf) ==== */
        /* Ajuste ICI la hauteur réservée à l'en-tête et au pied de page */
        /* Exemple : 120px haut, 90px bas */
        @page {
            margin: 120px 18mm 90px 18mm;
            /* top right bottom left */
        }

        /* ==== En-tête & Pied de page fixes ==== */
        header {
            position: fixed;
            top: -120px;
            /* = - marge haute @page */
            left: 0;
            right: 0;
            height: 120px;
            /* = marge haute @page */
            padding: 0;
        }

        footer {
            position: fixed;
            bottom: -90px;
            /* = - marge basse @page */
            left: 0;
            right: 0;
            height: 90px;
            /* = marge basse @page */
            padding: 0;
        }

        /* ==== Corps ==== */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            /* ne pas ajouter de marge body (c'est @page qui gère) */
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            /* déjà géré par @page, on ne rajoute pas de padding vertical */
            box-sizing: border-box;
        }

        h1,
        h2,
        h3 {
            margin: 0 0 6px;
        }

        p {
            margin: 0 0 1em;
            line-height: 1.6;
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

        /* Évite les coupures moches dans les sections importantes */
        .section {
            page-break-inside: avoid;
            margin-bottom: 16px;
        }

        .box {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 10px;
        }

        /* ==== Tableaux de contenu ==== */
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

        .no-border td,
        .no-border th {
            border: none;
        }

        /* Empêche les ruptures de lignes au milieu d’une ligne/thead */
        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        thead {
            display: table-header-group;
        }

        /* Refaire le thead à chaque page */
        tfoot {
            display: table-row-group;
        }

        /* ==== Badges / chips ==== */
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

        /* ==== EN-TÊTE (sans traits) ==== */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
        }

        .brand-col {
            width: 60%;
        }

        .icons-col {
            width: 40%;
            text-align: right;
        }

        .logo-cell {
            width: 130px;
            white-space: nowrap;
        }

        .logo {
            width: 120px;
        }

        .tagline {
            font-size: 11px;
            font-weight: bold;
            line-height: 1.4;
            margin: 0;
            padding-left: 30px;
            padding-right: 30px;
        }

        .icons img {
            height: 24px;
            margin-left: 8px;
        }

        /* ==== PIED DE PAGE (ne couvre plus le contenu) ==== */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td {
            border: none;
            vertical-align: middle;
            line-height: 1.4;
            padding: 8px 0;
        }

        .footer-left {
            width: 50%;
            text-align: left;
            background-color: #0056b3;
            color: #fff;
            padding: 8px 10px;
        }

        .footer-right {
            width: 50%;
            text-align: right;
            color: #000;
            padding: 8px 0 8px 10px;
        }
    </style>
</head>

<body>

    <header>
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
        @endphp

        <table class="header-table">
            <tr>
                <td class="brand-col">
                    <table class="header-table">
                        <tr>
                            <td class="logo-cell">
                                @if($logoSrc !== '')
                                <img class="logo" src="{{ $logoSrc }}" alt="Logo">
                                @endif
                            </td>
                            <td>
                                <p class="tagline">
                                    Energie électrique, Télécoms<br>
                                    Forage et adduction d'eau<br>
                                    BTP et Formation
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="icons-col">
                    <div class="icons">
                        @foreach ($icons as $icon)
                        @php $src = $b64($icon); @endphp
                        @if($src !== '')
                        <img src="{{ $src }}" alt="Icon">
                        @endif
                        @endforeach
                    </div>
                </td>
            </tr>
        </table>
    </header>

    <footer>
        <table class="footer-table">
            <tr>
                <td class="footer-left">
                    +229 97 00 00 93 / 69 66 54 78 / 21 60 38 80<br>
                    contact@inov2b.com
                </td>
                <td class="footer-right">
                    RCCM RB/ABC/1BB/2319 &nbsp; • &nbsp; IFU 3201810370598<br>
                    Abomey-Calavi qtier Arconville, Parcelle 416A lot 22 Maison ALEMOU
                </td>
            </tr>
        </table>
    </footer>

    <main class="container">
        <!-- TITRE -->
        <div class="section">
            @if($event->type === 'general_assembly')
            <h1 style="text-align: center;">Procès Verbal</h1>
            @else
            <h1 style="text-align: center;">Compte Rendu de réunion</h1>
            @endif
        </div>

        <!-- Informations générales -->
        <div class="section">
            <h2>Informations générales</h2>
            <table class="">
                <tr>
                    <td colspan="2"><strong>Titre :</strong> {{ $general['title'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Objet :</strong> {{ $general['subject'] ?? '-' }}</td>
                    <td><strong>Lieu :</strong> {{ $general['location'] ?? '-' }}</td>
                </tr>

                <tr>
                    <td><strong>Type :</strong> {{ $general['type'] ?? '-' }}</td>
                    <td>
                        <strong>Statut :</strong>
                        @if(!empty($general['is_published']))
                        Publié
                        @else
                        Non publié
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <!-- Description de l’évènement -->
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
                            @if(($p['type'] ?? '') === 'Interne') Interne
                            @elseif(($p['type'] ?? '') === 'Externe') Externe
                            @else — @endif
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


        @if($event->type === 'general_assembly')

        <div class="section" style="margin-top: 30px; page-break-inside: auto;">
            <h2>Signatures des participants</h2>
            <p>Les participants présents ou représentés attestent de la validité des délibérations.</p>

            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr>
                        <th style="width: 35%;">Nom & Prénom</th>
                        <th style="width: 30%;">Structure / Type</th>
                        <th style="width: 35%;">Signature</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendance as $p)
                    
                    @if(isset($p['status']))
                    <tr class="signature-row">
                        <td>{{ $p['name'] ?? '—' }}</td>
                        <td>
                            {{ $p['company'] ?? '—' }}
                            <span class="muted small">({{ $p['type'] ?? '—' }})</span>
                        </td>
                        <td>
                            @if(isset($p['status']) && $p['status'] === 'procuration')
                            <span class="muted"><i>(Procuration)</i></span>
                            @else
                            
                            @endif
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="3" class="muted">Aucun participant prévu.</td>
                    </tr>
                    @endforelse

                    @foreach($extraParticipants as $ep)
                    @if(isset($ep['status']) && $ep['status'] === 'present')
                    <tr class="signature-row">
                        <td>{{ $ep['nom'] ?? '—' }}</td>
                        <td>
                            {{ $ep['enterprise'] ?? '—' }}
                            <span class="muted small">(Externe)</span>
                        </td>
                        <td>
                            
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section" style="margin-top: 70px;">
            <div style="text-align: right;">
                @php
                $date = now();
                $mois = [
                1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
                5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
                9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
                ];
                @endphp

                Abomey-Calavi, le {{ $date->format('d') }} {{ $mois[$date->month] }} {{ $date->format('Y') }}
            </div>
            <p style="text-align: center;">Pour le Procès Verbal,</p>
            <table style="width: 100%; border-collapse: collapse; text-align: center;">
                <tr>
                    <td style="width: 100%; vertical-align: top;">
                        <p><strong>Rapporteur</strong></p>
                        <div style="height: 60px; border-bottom: 1px solid #000; margin: 20px 40px;"></div>
                        <p>{{ $general['reporter'] ?? '—' }}</p>
                    </td>
                </tr>
            </table>
        </div>

        @else

        <div class="section" style="margin-top: 70px;">
            <div style="text-align: right;">
                @php
                $date = now();
                $mois = [
                1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
                5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
                9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
                ];
                @endphp

                Abomey-Calavi, le {{ $date->format('d') }} {{ $mois[$date->month] }} {{ $date->format('Y') }}
            </div>
            <p style="text-align: center;">Ont signé,</p>
            <table style="width: 100%; border-collapse: collapse; text-align: center;">
                <tr>
                    <td style="width: 30%; vertical-align: top;">
                        <p><strong>Rapporteur</strong></p>
                        <div style="height: 50px; border-bottom: 1px solid #000; margin: 20px 40px;"></div>
                        <p>{{ $general['reporter'] ?? '—' }}</p>
                    </td>
                    <td style="width: 30%; vertical-align: top;">
                        <p><strong>Animateur/Président</strong></p>
                        <div style="height: 50px; border-bottom: 1px solid #000; margin: 20px 40px;"></div>
                        <p>{{ $general['moderator'] ?? '—' }}</p>
                    </td>
                </tr>
            </table>
        </div>

        @endif


</body>

</html>