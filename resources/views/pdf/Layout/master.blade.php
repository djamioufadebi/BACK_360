<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Document PDF INOV\'2B')</title>
    <style>
        /* Styles globaux pour le PDF */
        body {
            font-family: 'DejaVu Sans', sans-serif; /* Important pour les accents */
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #333;
            position: relative;
            min-height: 100vh; /* Permet au footer de se positionner en bas */
        }
        .page {
            box-sizing: border-box;
            padding: 120px 40px 80px 40px; /* Padding pour laisser la place à l'en-tête et au pied de page */
            min-height: 100vh; /* Important pour chaque page */
            page-break-after: always; /* Force une nouvelle page pour chaque .page, ou utilisez pour les sections de contenu */
        }
        .page:last-of-type {
            page-break-after: avoid; /* Pas de saut de page après le dernier élément */
        }

        /* En-tête */
        .header-pdf {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 100px; /* Hauteur de l'en-tête */
            padding: 10px 40px;
            background-color: #ffffff; /* Fond blanc */
            border-bottom: 1px solid #eee;
            z-index: 1000;
        }
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        .header-left img {
            max-height: 70px;
            float: left; /* Pour que le texte puisse s'enrouler */
            margin-right: 15px;
        }
        .header-left p {
            font-size: 10px;
            margin: 0;
            line-height: 1.3;
            color: #555;
        }
        .header-right {
            text-align: right;
            font-size: 10px;
            color: #555;
        }
        .header-right .icons img {
            height: 16px;
            vertical-align: middle;
            margin-left: 5px;
        }
        .header-right .date {
            margin-top: 5px;
            font-weight: bold;
            color: #333;
        }
        .ref-section {
            text-align: left;
            margin-top: 10px;
            font-size: 10px;
            padding-left: 40px; /* Aligné avec le contenu */
        }
        .ref-section strong {
            color: #0056b3;
        }

        /* Pied de page */
        .footer-pdf {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px; /* Hauteur du pied de page */
            padding: 10px 40px;
            background-color: #f8f8f8; /* Légèrement gris */
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 8px;
            color: #666;
            z-index: 1000;
        }
        .footer-pdf p {
            margin: 2px 0;
            line-height: 1.2;
        }
        .footer-pdf .legal-info {
            font-size: 7px;
            color: #888;
        }

        /* Styles généraux pour le contenu */
        h1, h2, h3, h4 {
            color: #0056b3;
            margin-top: 15px;
            margin-bottom: 8px;
        }
        h1 { font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        h2 { font-size: 14px; color: #007bff; }
        h3 { font-size: 12px; }
        p {
            line-height: 1.5;
            margin-bottom: 5px;
        }

        /* Styles spécifiques au rapport */
        .report-section {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f8ff; /* Bleu très clair */
            color: #0056b3;
            font-weight: bold;
        }
        .status-Terminé { background-color: #d4edda; color: #155724; } /* Vert clair */
        .status-En_cours { background-color: #fff3cd; color: #856404; } /* Jaune clair */
        .status-En_retard { background-color: #f8d7da; color: #721c24; } /* Rouge clair */
        .status-Pending { background-color: #e2e6ea; color: #383d41; } /* Gris clair */
        .score-box {
            background-color: #0056b3; /* Couleur principale INOV'2B */
            color: #fff;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
        }
        .observation-box {
            background-color: #e7f0fa; /* Bleu très clair */
            border: 1px solid #b8daff;
            padding: 10px;
            margin-top: 15px;
            border-radius: 5px;
            font-size: 10px;
        }
        .note {
            font-style: italic;
            color: #777;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    {{-- En-tête fixe --}}
    <div class="header-pdf">
        @include('pdf.partials.header', ['report_date' => $report_date ?? date('d F Y')])
    </div>

    {{-- Contenu du document, chaque section de contenu doit être dans un .page --}}
    <div class="page">
        @yield('content')
    </div>

    {{-- Pied de page fixe --}}
    <div class="footer-pdf">
        @include('pdf.partials.footer')
    </div>
</body>
</html>