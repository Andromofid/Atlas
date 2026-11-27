<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="">
    <div class="p-8">
        <h1 class="text-4xl text-ink">Ourika Valley</h1>
        <p class="text-ink-soft">Full-day trip from Marrakech</p>
        <button class="mt-4 rounded-lg bg-terracotta px-6 py-3 font-semibold text-white hover:bg-terracotta-dark">
            Book now
        </button>
    </div>
</body>

</html>