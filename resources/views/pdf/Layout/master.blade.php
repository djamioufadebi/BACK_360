<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Document PDF INOV\'2B')</title>
    <style>
       
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #333;
            position: relative;
            min-height: 100vh;
        }
        .page {
            box-sizing: border-box;
            padding: 120px 40px 80px 40px;
            min-height: 100vh;
            page-break-after: always;
        }
        .page:last-of-type {
            page-break-after: avoid;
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

        /* Pied de page */
        .footer-pdf {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px; /* Hauteur suffisante pour le contenu */
            padding: 10px 40px;
            background-color: #0056b3; /* Fond bleu */
            color: #fff; /* Texte blanc */
            font-size: 8px;
            z-index: 1000;
        }
        .footer-pdf .footer-content-wrapper {
            display: flex; /* Active Flexbox */
            justify-content: space-between; /* Place un bloc à gauche et l'autre à droite */
            align-items: center; /* Centre les blocs verticalement */
            width: 100%;
            height: 100%;
        }

        /* Styles pour les blocs gauche et droite */
        .footer-block {
            display: flex;
            flex-direction: column; /* Les éléments à l'intérieur de chaque bloc s'empilent verticalement */
            justify-content: center; /* Centre le contenu verticalement dans le bloc */
        }
        .footer-left-block {
            align-items: flex-start; /* Aligne le texte du bloc de gauche à gauche */
        }
        .footer-right-block {
            align-items: flex-end; /* Aligne le texte du bloc de droite à droite */
            text-align: right; /* Assure que le texte est bien aligné à droite */
        }
        
        /* Styles pour les éléments de contact (bloc de gauche) */
        .contact-item {
            display: flex;
            align-items: center; /* Aligne l'icône et le texte verticalement */
            margin-bottom: 5px; /* Espace entre la ligne de téléphone et d'email */
        }
        .contact-item:last-child {
            margin-bottom: 0;
        }
        .contact-icon {
            height: 12px; /* Taille des icônes de contact */
            margin-right: 8px; /* Espace entre l'icône et le texte */
            object-fit: contain;
        }

        /* Styles pour les paragraphes et labels */
        .footer-pdf p {
            margin: 2px 0;
            line-height: 1.2;
            color: #fff;
        }
        .footer-pdf .footer-label,
        .footer-pdf .footer-separator {
            font-weight: normal;
            font-size: 9px;
        }
        .footer-pdf .address-line {
            font-style: italic;
            font-size: 9px;
        }
        .footer-pdf .copyright-line {
            font-size: 7px;
            color: #ccc;
            margin-top: 5px;
        }

        /* Styles pour la numérotation des pages */
        .page-number-info {
            position: absolute;
            left: 50%; /* Centre horizontalement */
            transform: translateX(-50%); /* Ajustement fin pour un centrage parfait */
            bottom: 5px;
            font-size: 8px;
            color: #fff;
        }


    </style>
</head>
<body>

    <div class="header-pdf">
        @include('pdf.partials.header', ['report_date' => $report_date ?? date('d F Y')])
    </div>

    <div class="page">
        @yield('content')
    </div>

    <div class="footer-pdf">
        @include('pdf.partials.footer')
    </div>
</body>
</html> 
