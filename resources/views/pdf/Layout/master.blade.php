{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Document PDF INOV\'2B')</title>
    <style>
        @page {
            margin: 120px 40px 70px 40px; /* Espace pour header et footer */
        }

        body {
            font-family: 'DejaVu Sans', sans-serif; /* DejaVu Sans est excellent pour les caractères spéciaux */
            font-size: 10px;
            color: #333;
        }

        /* --- HEADER --- */
        .header-pdf {
            position: fixed;
            top: -110px; /* Ajuster pour remonter hors de la marge de base */
            left: 0px;
            right: 0px;
            height: 100px;
            padding: 10px 40px 0 40px;
        }

        /* --- FOOTER --- */
        .footer-pdf {
            position: fixed;
            bottom: -60px; /* Ajuster pour descendre hors de la marge de base */
            left: 0px;
            right: 0px;
            height: 60px;
            background-color: #0056b3;
            color: #ffffff;
        }

        .footer-content {
            padding: 10px 40px;
        }

        /* --- Numérotation des pages --- */
        .page-number:after {
            content: "Page " counter(page);
            position: absolute;
            right: 40px;
            bottom: -25px; /* Positionnement relatif au footer */
            font-size: 8px;
            color: #ffffff;
        }

        /* --- Contenu principal --- */
        main {
            width: 100%;
        }
        
        /* Styles généraux (vous pouvez garder les vôtres) */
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
            word-wrap: break-word;
        }
        th {
            background-color: #f0f8ff;
            color: #0056b3;
            font-weight: bold;
        }
        h1 { font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #0056b3; }
        h2 { font-size: 14px; color: #007bff; }
    </style>
</head>
<body>
    <header class="header-pdf">
        @include('pdf.partials.header', [
            'report_date' => $report_date ?? now(),
            'reference' => $reference ?? null
        ])
    </header>

    <footer class="footer-pdf">
        @include('pdf.partials.footer')
        <div class="page-number"></div>
    </footer>

    <main>
        @yield('content')
    </main>
</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('pdf-title')</title>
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
            padding: 5px;
            box-sizing: border-box;
        }
        .header, .footer, .content {
            width: 100%;
        }
        p {
            margin: 0 0 1em 0;
            line-height: 1.6;
        }

    </style>

    {{-- créer des styles spécifiques pour les pdf pour chaque view à l'aide de @stack('pdf-styles') --}}
    @stack('pdf-styles')
</head>
<body>

<div class="container">

    {{-- L'en-tête sera inclus ici --}}
    @include('pdf.partials.header')

    {{-- Le contenu principal sera injecté ici --}}
    <main>
        @yield('pdf-content')
    </main>

</div>

{{-- Le pied de page est placé hors du container pour se fixer en bas de la page --}}
@include('pdf.partials.footer')

</body>
</html>

