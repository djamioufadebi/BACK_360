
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


    @include('pdf.partials.header')


    <main>
        @yield('pdf-content')
    </main>

</div>

@include('pdf.partials.footer')

</body>
</html>

